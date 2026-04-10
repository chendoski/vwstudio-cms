/* public/assets/trades/trades.js
 *
 * Requires:
 * - Bootstrap 5 bundle (modal events)
 * - TomSelect + tom-select.bootstrap5 CSS
 *
 * Expects CSRF meta tags (CI4):
 * <meta name="csrf-token-name" content="<?= csrf_token() ?>">
 * <meta name="csrf-token-value" content="<?= csrf_hash() ?>">
 */

(() => {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  ready(() => {
    // -----------------------------
    // CSRF helpers (CI4)
    // -----------------------------
    function getCsrf() {
      const name = document.querySelector('meta[name="csrf-token-name"]')?.getAttribute('content') || '';
      const value = document.querySelector('meta[name="csrf-token-value"]')?.getAttribute('content') || '';
      return { name, value };
    }

    function setCsrfHash(newHash) {
      if (!newHash) return;
      const meta = document.querySelector('meta[name="csrf-token-value"]');
      if (meta) meta.setAttribute('content', newHash);
    }

    // -----------------------------
    // HTTP helpers
    // -----------------------------
    async function getJson(url) {
      const res = await fetch(url, {
        method: 'GET',
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });

      let data = {};
      try { data = await res.json(); } catch (_) {}

      if (data?.csrfHash) setCsrfHash(data.csrfHash);

      if (!res.ok) {
        const msg = data?.message || `Request failed (${res.status})`;
        throw new Error(msg);
      }
      return data;
    }

    async function postForm(url, payload) {
      const csrf = getCsrf();
      const body = new URLSearchParams();

      Object.entries(payload || {}).forEach(([k, v]) => {
        if (Array.isArray(v)) {
          v.forEach((x) => body.append(`${k}[]`, x));
        } else if (v !== undefined && v !== null) {
          body.append(k, String(v));
        }
      });

      if (csrf.name && csrf.value) {
        body.append(csrf.name, csrf.value);
      }

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body,
        credentials: 'same-origin',
      });

      let data = {};
      try { data = await res.json(); } catch (_) {}

      if (data?.csrfHash) setCsrfHash(data.csrfHash);

      if (!res.ok) {
        const msg = data?.message || 'Could not add';
        throw new Error(msg);
      }
      return data;
    }

    // -----------------------------
    // Date helper
    // -----------------------------
    function nowDatetimeLocal() {
      const now = new Date();
      const pad = (n) => String(n).padStart(2, '0');
      return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    }

    function nowLocalForInput() {
      return nowDatetimeLocal();
    }

    // -----------------------------
    // TomSelect init with "create" via API (hardened)
    // -----------------------------
    function initTomSelectMulti(selectEl, opts) {
      if (!selectEl) return null;

      const TS = window.TomSelect;
      if (typeof TS !== 'function') {
        console.warn('[Trades] TomSelect is not available as a function. window.TomSelect=', TS);
        return null;
      }

      // prevent double-init if modal opens multiple times
      if (selectEl.tomselect) return selectEl.tomselect;

      const {
        createUrl = null,
        createParam = 'name',
        createTransform = (typed) => ({ [createParam]: typed }),
        placeholder = '',
      } = (opts || {});

      return new TS(selectEl, {
        plugins: ['remove_button'],
        persist: true,
        create: !!createUrl,
        placeholder,
        createOnBlur: true,
        create: createUrl ? async (input, cb) => {
          try {
            const typed = String(input || '').trim();
            if (!typed) return cb();

            const data = await postForm(createUrl, createTransform(typed));

            // expected JSON: { ok:true, id:<int>, name:<string>, csrfHash:<string> }
            const id = data.id ?? data.strategy_id ?? data.mistake_id;
            const name = data.name ?? typed;

            if (!id) throw new Error('Invalid response from server');

            cb({ value: String(id), text: String(name) });
          } catch (err) {
            alert(err?.message || 'Could not add');
            cb();
          }
        } : false,
      });
    }

    // Global create URLs (derive from selects when available)
    function getStrategyCreateUrl() {
      return document.getElementById('strategySelect')?.dataset?.createUrl
          || document.getElementById('editStrategySelect')?.dataset?.createUrl
          || '/admin/trades/library/api/strategies';
    }
    function getMistakeCreateUrl() {
      return document.getElementById('mistakeSelect')?.dataset?.createUrl
          || document.getElementById('editMistakeSelect')?.dataset?.createUrl
          || '/admin/trades/library/api/mistakes';
    }

    // Lazy instances (so they init even if modal HTML is injected late)
    let strategyTS = null;
    let mistakeTS = null;
    let editStrategyTS = null;
    let editMistakeTS = null;

    function ensureCreateTomSelects() {
      const strategySelect = document.getElementById('strategySelect');
      const mistakeSelect = document.getElementById('mistakeSelect');

      if (!strategyTS && strategySelect) {
        strategyTS = initTomSelectMulti(strategySelect, {
          createUrl: getStrategyCreateUrl(),
          createParam: 'name',
          placeholder: 'Select strategies (type to search)…',
        });
      }

      if (!mistakeTS && mistakeSelect) {
        mistakeTS = initTomSelectMulti(mistakeSelect, {
          createUrl: getMistakeCreateUrl(),
          createParam: 'name',
          placeholder: 'Select mistakes (type to search)…',
        });
      }
    }

    function ensureEditTomSelects() {
      const s = document.getElementById('editStrategySelect');
      const m = document.getElementById('editMistakeSelect');

      if (!editStrategyTS && s) {
        editStrategyTS = initTomSelectMulti(s, {
          createUrl: getStrategyCreateUrl(),
          createParam: 'name',
          placeholder: 'Strategies…',
        });
      }

      if (!editMistakeTS && m) {
        editMistakeTS = initTomSelectMulti(m, {
          createUrl: getMistakeCreateUrl(),
          createParam: 'name',
          placeholder: 'Mistakes…',
        });
      }
    }

    // -----------------------------
// Create Trade modal: timestamp + add-contracts + cloning
// -----------------------------
    const tradeModalEl = document.getElementById('tradeModal');
    const tradeAtInput = document.getElementById('tradeAtLocal');

    async function loadTradeMetaById(tradeId) {
      return await getJson(`/admin/trades/meta/${encodeURIComponent(tradeId)}`);
    }

    function setCreateMode(form, titleEl, submitEl) {
      if (form) form.action = '/admin/trades/create';
      if (titleEl) titleEl.textContent = 'Record Trade';
      if (submitEl) submitEl.textContent = 'Save Trade';

      // re-enable fields in case a previous open disabled them
      document.querySelector('#tradeModal select[name="asset_type"]')?.removeAttribute('disabled');
      document.querySelector('#tradeModal select[name="side"]')?.removeAttribute('disabled');
      document.querySelector('#tradeModal input[name="asset_name"]')?.removeAttribute('readonly');

      // restore position create button (if you hide it in add-contracts)
      document.getElementById('createPositionBtn')?.style.removeProperty('display');
    }

    function setAddContractsMode(btn, form, titleEl, submitEl) {
      const id = btn.getAttribute('data-add-to-id');
      if (!id) return false;

      if (form) form.action = `/admin/trades/add-contracts/${encodeURIComponent(id)}`;
      if (titleEl) titleEl.textContent = 'Add Contracts';
      if (submitEl) submitEl.textContent = 'Add';

      // Prefill identity fields
      const assetType   = btn.getAttribute('data-asset-type') || 'stock';
      const assetName   = btn.getAttribute('data-asset-name') || '';
      const side        = btn.getAttribute('data-side') || 'buy';
      const positionKey = btn.getAttribute('data-position-key') || '';

      const elAssetType = document.querySelector('#tradeModal select[name="asset_type"]');
      const elAssetName = document.querySelector('#tradeModal input[name="asset_name"]');
      const elSide      = document.querySelector('#tradeModal select[name="side"]');

      if (elAssetType) elAssetType.value = assetType;
      if (elAssetName) elAssetName.value = assetName;
      if (elSide)      elSide.value = side;

      // Lock identity fields to prevent accidental new-trade changes
      elAssetType?.setAttribute('disabled', 'disabled');
      elSide?.setAttribute('disabled', 'disabled');
      elAssetName?.setAttribute('readonly', 'readonly');

      // Position key (keep if you use it for grouping)
      const pk = document.getElementById('positionKey');
      if (pk) pk.value = positionKey;

      // Clear fill fields so user enters the added contracts
      document.querySelector('#tradeModal input[name="amount"]') && (document.querySelector('#tradeModal input[name="amount"]').value = '');
      document.querySelector('#tradeModal input[name="price"]') && (document.querySelector('#tradeModal input[name="price"]').value = '');
      document.querySelector('#tradeModal input[name="fees"]') && (document.querySelector('#tradeModal input[name="fees"]').value = '');

      // Prevent creating a new position while adding
      const createPosBtn = document.getElementById('createPositionBtn');
      if (createPosBtn) createPosBtn.style.display = 'none';

      // If your create form has hidden fields that would accidentally create/attach positions, clear them
      document.getElementById('createPositionId') && (document.getElementById('createPositionId').value = '');

      return true;
    }

    async function setCloneMode(btn) {
      // not a clone action
      if (!btn || btn.getAttribute('data-clone') !== '1') return false;

      const fromId = btn.getAttribute('data-clone-from-id');
      const positionKey = btn.getAttribute('data-position-key') || '';

      // Base fields
      const assetType   = btn.getAttribute('data-asset-type') || 'stock';
      const assetName   = btn.getAttribute('data-asset-name') || '';
      const side        = btn.getAttribute('data-side') || 'buy';
      const stop        = btn.getAttribute('data-stop-price') || '';
      const target      = btn.getAttribute('data-target-price') || '';
      const underlying  = btn.getAttribute('data-underlying-price') || '';

      // Set create form inputs
      const elAssetType = document.querySelector('#tradeModal select[name="asset_type"]');
      const elAssetName = document.querySelector('#tradeModal input[name="asset_name"]');
      const elSide      = document.querySelector('#tradeModal select[name="side"]');

      const elStop      = document.querySelector('#tradeModal input[name="stop_price"]');
      const elTarget    = document.querySelector('#tradeModal input[name="target_price"]');
      const elUnderlying= document.querySelector('#tradeModal input[name="underlying_price"]');

      if (elAssetType) elAssetType.value = assetType;
      if (elAssetName) elAssetName.value = assetName;
      if (elSide)      elSide.value = side;

      if (elStop)       elStop.value = stop;
      if (elTarget)     elTarget.value = target;
      if (elUnderlying) elUnderlying.value = underlying;

      const pk = document.getElementById('positionKey');
      if (pk) pk.value = positionKey;

      // Clear the “new trade fill” fields
      const amt  = document.querySelector('#tradeModal input[name="amount"]');
      const price= document.querySelector('#tradeModal input[name="price"]');
      const fees = document.querySelector('#tradeModal input[name="fees"]');
      if (amt) amt.value = '';
      if (price) price.value = '';
      if (fees) fees.value = '';

      // Clone strategies/mistakes from the source trade via meta endpoint
      try {
        if (fromId && (strategyTS || mistakeTS)) {
          const meta = await loadTradeMetaById(fromId);

          const strategyIds = Array.isArray(meta.strategy_ids) ? meta.strategy_ids.map(String) : [];
          const mistakeIds  = Array.isArray(meta.mistake_ids)  ? meta.mistake_ids.map(String)  : [];

          if (strategyTS) {
            strategyTS.clear(true);
            strategyTS.setValue(strategyIds, true);
          }
          if (mistakeTS) {
            mistakeTS.clear(true);
            mistakeTS.setValue(mistakeIds, true);
          }
        }
      } catch (err) {
        console.error(err);
      }

      return true;
    }

    tradeModalEl?.addEventListener('show.bs.modal', async (e) => {
      ensureCreateTomSelects();

      const btn = e.relatedTarget;

      const form     = tradeModalEl.querySelector('form');
      const titleEl  = tradeModalEl.querySelector('.modal-title');
      const submitEl = tradeModalEl.querySelector('button[type="submit"]');

      // Default everything first (prevents "sticky" state between opens)
      setCreateMode(form, titleEl, submitEl);

      // Always set timestamp if empty
      if (tradeAtInput && !tradeAtInput.value) {
        tradeAtInput.value = nowDatetimeLocal();
      }

      // If opening normally (not clone), clear positionKey
      const pk = document.getElementById('positionKey');
      if (pk && (!btn || btn.getAttribute('data-clone') !== '1')) {
        pk.value = '';
      }

      // Mode precedence:
      // 1) add-contracts
      // 2) clone
      // 3) create (default)
      if (btn && btn.getAttribute('data-add-to-id')) {
        setAddContractsMode(btn, form, titleEl, submitEl);
        return;
      }

      if (btn && btn.getAttribute('data-clone') === '1') {
        await setCloneMode(btn);
        return;
      }
    });


    // -----------------------------
    // Day Notes modal: prefill from button data
    // -----------------------------
    const dayNotesModal = document.getElementById('dayNotesModal');

    dayNotesModal?.addEventListener('show.bs.modal', (e) => {
      const btn = e.relatedTarget;

      // Default to today if missing
      //const today = new Date().toISOString().slice(0, 10);
      //const date = btn?.getAttribute('data-trade-date') || today;

      const preOpen = btn?.getAttribute('data-pre-open') || '';
      const eod = btn?.getAttribute('data-eod') || '';

      const dateInput = document.getElementById('dayTradeDate');
      const preInput = document.getElementById('dayPreOpen');
      const eodInput = document.getElementById('dayEod');

      //if (dateInput) dateInput.value = date;
      if (preInput) preInput.value = preOpen;
      if (eodInput) eodInput.value = eod;
      document.getElementById('dayId').value = btn.getAttribute('data-day-id') || '';
      document.getElementById('dayTradeDate').value = btn.getAttribute('data-trade-date') || '';
    });


    // -----------------------------
    // Edit modal: prefill + load strategies/mistakes via AJAX
    // -----------------------------
    const editModal = document.getElementById('editTradeModal');
    const editForm = document.getElementById('editTradeForm');

    const editFields = {
      assetType: document.getElementById('editAssetType'),
      assetName: document.getElementById('editAssetName'),
      side: document.getElementById('editSide'),
      amount: document.getElementById('editAmount'),
      price: document.getElementById('editPrice'),
      targetPrice: document.getElementById('editTargetPrice'),
      stopPrice: document.getElementById('editStopPrice'),
      fees: document.getElementById('editFees'),
      tradeAt: document.getElementById('editTradeAt'),
      notes: document.getElementById('editNotes'),
    };

    async function loadTradeMeta(tradeId) {
      const base = editModal?.dataset?.metaBaseUrl || '/admin/trades/meta';
      const url = `${base}/${encodeURIComponent(tradeId)}`;
      return await getJson(url);
    }

    editModal?.addEventListener('show.bs.modal', async (e) => {
      ensureEditTomSelects();

      const btn = e.relatedTarget;
      if (!btn) return;

      const id = btn.getAttribute('data-id');
      if (!id) return;

      if (editForm) editForm.action = `/admin/trades/update/${encodeURIComponent(id)}`;

      // Prefill from data-*
      if (editFields.assetType) editFields.assetType.value = btn.getAttribute('data-asset-type') || 'stock';
      if (editFields.assetName) editFields.assetName.value = btn.getAttribute('data-asset-name') || '';
      if (editFields.side) editFields.side.value = btn.getAttribute('data-side') || 'buy';
      if (editFields.amount) editFields.amount.value = btn.getAttribute('data-amount') || 1;
      if (editFields.price) editFields.price.value = btn.getAttribute('data-price') || '';
      if (editFields.targetPrice) editFields.targetPrice.value = btn.getAttribute('data-target-price') || '';
      if (editFields.stopPrice) editFields.stopPrice.value = btn.getAttribute('data-stop-price') || '';
      if (editFields.fees) editFields.fees.value = btn.getAttribute('data-fees') || '';
      if (editFields.tradeAt) editFields.tradeAt.value = btn.getAttribute('data-trade-at') || '';
      if (editFields.notes) editFields.notes.value = btn.getAttribute('data-notes') || '';

      const editUnderlying = document.getElementById('editUnderlyingPrice');
      if (editUnderlying) editUnderlying.value = btn.getAttribute('data-underlying-price') || '';

      const editMark = document.getElementById('editMarkPrice');
      if (editMark) editMark.value = btn.getAttribute('data-mark-price') || '';

      // Load selected strategies/mistakes if edit selects exist
      if (!editStrategyTS && !editMistakeTS) return;

      try {
        const meta = await loadTradeMeta(id);

        const strategyIds = Array.isArray(meta.strategy_ids) ? meta.strategy_ids.map(String) : [];
        const mistakeIds  = Array.isArray(meta.mistake_ids)  ? meta.mistake_ids.map(String)  : [];

        if (editStrategyTS) {
          editStrategyTS.clear(true);
          editStrategyTS.setValue(strategyIds, true);
        }
        if (editMistakeTS) {
          editMistakeTS.clear(true);
          editMistakeTS.setValue(mistakeIds, true);
        }
      } catch (err) {
        console.error(err);
      }
    });

    // -----------------------------
    // Underlying field toggle
    // -----------------------------
    function toggleUnderlyingField(assetType, wrapEl, inputEl) {
      if (!wrapEl || !inputEl) return;
      const show = assetType === 'option';
      wrapEl.classList.toggle('d-none', !show);
      if (!show) inputEl.value = '';
    }

    // Create modal toggle
    const assetTypeSelect = document.querySelector('#tradeModal select[name="asset_type"]');
    const underlyingWrap = document.getElementById('underlyingPriceWrap');
    const underlyingInput = document.getElementById('underlyingPrice');

    assetTypeSelect?.addEventListener('change', () => {
      toggleUnderlyingField(assetTypeSelect.value, underlyingWrap, underlyingInput);
    });

    tradeModalEl?.addEventListener('show.bs.modal', () => {
      toggleUnderlyingField(assetTypeSelect?.value || 'stock', underlyingWrap, underlyingInput);
    });

    // Edit modal toggle
    const editAssetTypeSelect = document.getElementById('editAssetType');
    const editUnderlyingWrap = document.getElementById('editUnderlyingPriceWrap');
    const editUnderlyingInput = document.getElementById('editUnderlyingPrice');

    editAssetTypeSelect?.addEventListener('change', () => {
      toggleUnderlyingField(editAssetTypeSelect.value, editUnderlyingWrap, editUnderlyingInput);
    });

    editModal?.addEventListener('show.bs.modal', () => {
      toggleUnderlyingField(editAssetTypeSelect?.value || 'stock', editUnderlyingWrap, editUnderlyingInput);
    });

    // -----------------------------
    // Exits: load + render + add + delete
    // -----------------------------
    async function loadExits(tradeId) {
      return await getJson(`/admin/trades/exits/${encodeURIComponent(tradeId)}`);
    }

    function setEntryLocked(locked) {
      const ids = ['editAssetType','editAssetName','editSide','editAmount','editPrice','editTradeAt','editFees'];
      ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.disabled = !!locked;
      });
    }

    function renderExits(payload) {
      const body = document.getElementById('exitTableBody');
      const remainingEl = document.getElementById('exitRemainingQty');

      const statusEl = document.getElementById('exitTradeStatus');
      const closedQtyEl = document.getElementById('exitClosedQty');
      const totalQtyEl = document.getElementById('exitTotalQty');
      const plEl = document.getElementById('exitRealizedPl');
      const rrEl = document.getElementById('exitRR');

      setEntryLocked(!!payload.lock_entry);

      if (statusEl) statusEl.textContent = payload.status ? String(payload.status).toUpperCase() : '—';
      if (closedQtyEl) closedQtyEl.textContent = payload.closed_qty ?? '—';
      if (totalQtyEl) totalQtyEl.textContent = payload.amount ?? '—';

      if (plEl) {
        const v = payload.realized_pl;
        plEl.textContent = (v === null || v === undefined) ? '—' : Number(v).toFixed(2);
      }

      if (rrEl) {
        const rr = payload.rr;
        rrEl.textContent = (rr === null || rr === undefined) ? '—' : `1:${Number(rr).toFixed(2)}`;
      }

      if (remainingEl) remainingEl.textContent = String(payload.remaining_qty ?? '—');

      if (!body) return;
      const exits = payload.exits || [];

      if (!exits.length) {
        body.innerHTML = `<tr><td colspan="6" class="text-muted">No exits yet.</td></tr>`;
        return;
      }

      body.innerHTML = exits.map(e => `
        <tr>
          <td>${e.closed_at}</td>
          <td class="text-end">${e.qty}</td>
          <td class="text-end">${e.price}</td>
          <td class="text-end">${e.fees ?? ''}</td>
          <td>${(e.notes || '').replaceAll('<','&lt;').replaceAll('>','&gt;')}</td>
          <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger" data-exit-delete="${e.id}">Delete</button>
          </td>
        </tr>
      `).join('');
    }

    // When edit modal opens, set tradeId + load exits
    editModal?.addEventListener('show.bs.modal', async (e) => {
      const btn = e.relatedTarget;
      const tradeId = btn?.getAttribute('data-id');
      if (!tradeId) return;

      const exitTradeId = document.getElementById('exitTradeId');
      const exitClosedAt = document.getElementById('exitClosedAt');
      if (exitTradeId) exitTradeId.value = tradeId;
      if (exitClosedAt && !exitClosedAt.value) exitClosedAt.value = nowLocalForInput();

      try {
        const payload = await loadExits(tradeId);
        renderExits(payload);

        // auto default qty = remaining
        const qtyInput = document.getElementById('exitQty');
        if (qtyInput && payload.remaining_qty) qtyInput.value = payload.remaining_qty;
      } catch (err) {
        console.error(err);
      }
    });

    // Delete exit (delegated)
    document.addEventListener('click', async (e) => {
      const del = e.target.closest('[data-exit-delete]');
      if (!del) return;

      const id = del.getAttribute('data-exit-delete');
      if (!id) return;

      if (!confirm('Delete this exit?')) return;

      try {
        await postForm(`/admin/trades/exits/delete/${encodeURIComponent(id)}`, {});
        const tradeId = document.getElementById('exitTradeId')?.value;
        if (!tradeId) return;
        const refreshed = await loadExits(tradeId);
        renderExits(refreshed);
      } catch (err) {
        alert(err?.message || 'Could not delete exit');
      }
    });

    // Add exit (delegated, single handler, with busy lock)
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('#btnAddExit');
      if (!btn) return;

      e.preventDefault();

      if (btn.dataset.busy === '1') return;
      btn.dataset.busy = '1';
      btn.disabled = true;

      const msg = document.getElementById('exitStatusMsg');
      const tradeId = document.getElementById('exitTradeId')?.value;
      const qty = document.getElementById('exitQty')?.value;
      const price = document.getElementById('exitPrice')?.value;
      const fees = document.getElementById('exitFees')?.value;
      const closedAtLocal = document.getElementById('exitClosedAt')?.value;
      const notes = document.getElementById('exitNotes')?.value;

      try {
        if (!tradeId) return alert('Missing trade_id');
        if (!qty || !price) return alert('Qty and Close Price are required');

        if (msg) msg.textContent = 'Saving…';

        await postForm('/admin/trades/exits/create', {
          trade_id: tradeId,
          qty,
          price,
          fees,
          closed_at_local: closedAtLocal,
          notes,
        });

        const refreshed = await loadExits(tradeId);
        renderExits(refreshed);

        const qtyEl = document.getElementById('exitQty');
        if (qtyEl) qtyEl.value = refreshed.remaining_qty || '';

        const notesEl = document.getElementById('exitNotes');
        if (notesEl) notesEl.value = '';

        if (msg) msg.textContent = 'Saved.';
      } catch (err) {
        console.error(err);
        if (msg) msg.textContent = '';
        alert(err?.message || 'Could not add exit');
      } finally {
        btn.dataset.busy = '0';
        btn.disabled = false;
      }
    });

    document.querySelectorAll('.day-span').forEach(btn => {
      btn.addEventListener('click', () => {
        const span = btn.getAttribute('data-span'); // "1", "7", "30", "mtd", "ytd"
        const fromEl = document.querySelector('input[name="from"]');
        const toEl = document.querySelector('input[name="to"]');
        const form = btn.closest('form') || document.querySelector('form[method="get"]');

        const today = new Date();
        const to = today.toISOString().slice(0,10);

        let from = to;
        if (span === '7') {
          const d = new Date(today); d.setDate(d.getDate() - 6);
          from = d.toISOString().slice(0,10);
        } else if (span === '30') {
          const d = new Date(today); d.setDate(d.getDate() - 29);
          from = d.toISOString().slice(0,10);
        } else if (span === 'mtd') {
          const d = new Date(today); d.setDate(1);
          from = d.toISOString().slice(0,10);
        } else if (span === 'ytd') {
          const d = new Date(today); d.setMonth(0); d.setDate(1);
          from = d.toISOString().slice(0,10);
        } else if (span === 'all') {
          fromEl.value = '';
          toEl.value = '';
          form.submit();
          return;
        }

        fromEl.value = from;
        toEl.value = to;
        form.submit();
      });
    });





    // Optional warning: helps diagnose missing/clobbered TomSelect
    if (typeof window.TomSelect !== 'function') {
      console.warn('[Trades] TomSelect is not a function at runtime. typeof window.TomSelect=', typeof window.TomSelect, window.TomSelect);
      // Extra hint for DOM clobbering:
      const clobber = document.querySelector('#TomSelect, [name="TomSelect"]');
      if (clobber) console.warn('[Trades] DOM clobbering detected: element named TomSelect found:', clobber);
    }
  });
})();
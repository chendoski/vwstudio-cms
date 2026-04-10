<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use App\Modules\Streams\Services\EntryRepository;

class Entries extends Controller
{
    public function index(string $streamSlug)
    {
        $repo = new EntryRepository($streamSlug);
        return view('admin/entries/index', [
            'streamSlug' => $streamSlug,
            'entries' => $repo->paginate(25),
            'pager' => $repo->pager(),
            'title' => 'Entries',
            'heading' => 'Entries',
            'subheading' => $streamSlug,
            'active' => 'data',
        ]);
    }

    public function new(string $streamSlug)
    {
        $repo = new EntryRepository($streamSlug);
        return view('admin/entries/new', [
            'streamSlug' => $streamSlug,
            'form' => $repo->buildAdminForm(),
            'title' => 'New Entry',
            'heading' => 'New Entry',
            'subheading' => $streamSlug,
            'active' => 'data',
        ]);
    }

    public function create(string $streamSlug)
    {
        $repo = new EntryRepository($streamSlug);
        $result = $repo->createFromRequest($this->request);
        if (!$result['ok']) {
            return redirect()->back()->with('error', $result['error'])->withInput();
        }
        return redirect()->to('/admin/data/streams/' . $streamSlug . '/entries');
    }

    public function edit(string $streamSlug, int $id)
    {
        $repo = new EntryRepository($streamSlug);
        $entry = $repo->find($id);
        if (! $entry) {
            return $this->response->setStatusCode(404)->setBody('Entry not found');
        }

        return view('admin/entries/edit', [
            'streamSlug' => $streamSlug,
            'entryId' => $id,
            'form' => $repo->buildAdminForm($entry),
            'title' => 'Edit Entry',
            'heading' => 'Edit Entry',
            'subheading' => $streamSlug,
            'active' => 'data',
        ]);
    }

    public function update(string $streamSlug, int $id)
    {
        $repo = new EntryRepository($streamSlug);
        $result = $repo->updateFromRequest($id, $this->request);
        if (! $result['ok']) {
            return redirect()->back()->with('error', $result['error'])->withInput();
        }
        return redirect()->to('/admin/data/streams/' . $streamSlug . '/entries');
    }

    public function delete(string $streamSlug, int $id)
    {
        $repo = new EntryRepository($streamSlug);
        $repo->delete($id);
        return redirect()->to('/admin/data/streams/' . $streamSlug . '/entries');
    }
}

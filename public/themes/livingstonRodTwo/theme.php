<?php defined('BASEPATH') OR exit('No direct script access allowed');


class Theme_livingstonRodTwo extends Theme
{


  public $name			= 'Livingston Rod 2 Theme';
  public $version		= '1.0.0';
  public $author		= 'David Viciedo';
  public $author_website	= '';
  public $description	= 'Bootstrap 3.0 powered with FLATLY bootswatch theme';
  public $website		= 'http://www.viciedo.com/';
  public $options 		= array(
  
		'show_breadcrumbs' 	=> array(
			'title'         => 'Do you want to show breadcrumbs?',
			'description'   => 'If selected it shows a string of breadcrumbs at the top of the page.',
			'default'       => 'no',
			'type'          => 'radio',
			'options'       => 'yes=Yes|no=No',
			'is_required'   => TRUE
			
		)
		
		
	);
}
/* End of file theme.php */


<?php
 
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends MY_Controller {
	
	 public function __construct() {
        parent::__construct();
		
	}
	
	
	 public function index()
     {
        include '/../../../application/vendor/autoload.php';
        $app = include '/../../../application/bootstrap/app.php';
        $kernel = $app->make('Illuminate\Contracts\Http\Kernel')
        ->handle(\Illuminate\Http\Request::capture());
        // // $kernel->handle($request = Illuminate\Session\SessionManager::class);

        dd($app['auth']->user());

        // $id = (isset($_COOKIE[$app['config']['session.cookie']]) ? $app['encrypter']->decrypt($_COOKIE[$app['config']['session.cookie']], false) : null);

        // if ($id) {
        //     $app['session']->driver()->setId(explode('|', $id)[1]);
        //     $app['session']->driver()->start();

        //     Session::all();
        //     $app['auth']->getSession(); //  Illuminate\Session\Store
        //     Auth::user();
        //     $app['auth']->user();
        // } else {
        //     var_dump('NO SESSION ID');
        // }
        // echo '<pre>'; var_dump($kernel);
     }
}

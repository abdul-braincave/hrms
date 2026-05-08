<?php
defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . "libraries/RestController.php";

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/JWT.php';
require APPPATH . 'libraries/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class MY_ApiController extends RestController
{
	protected $jwt_user;

	public function __construct()
	{
		parent::__construct();
		$this->jwt_user = $this->validateToken();
	}

	protected function validateToken()
	{
		$header = $this->input->get_request_header('Authorization');
		if (!$header) {
			$this->response(['message' => 'Token missing'], 401);
		}

		list($type, $token) = explode(' ', $header);

		try {
			return JWT::decode($token, new Key('i2rjQMfhQxc3MucnP1QF1htPAsMTbKm3v4clabfYy5kvGKsl4MEWxyceso5eFTMc', 'HS256'));
		} catch (Exception $e) {
			$this->response(['message' => 'Invalid token'], 401);
		}
	}
}

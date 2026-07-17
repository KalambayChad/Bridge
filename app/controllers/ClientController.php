<?php
class ClientController extends Controller
{
    public function index(): void
    {
        $this->requireRole('CLIENT');
        $this->view('client/index', ['title' => 'Espace client']);
    }
}

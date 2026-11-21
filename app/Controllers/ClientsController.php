<?php
declare(strict_types=1);

final class ClientsController
{
    public function index(): void
    {
        View::render('admin/clients', [
            'title'   => 'Client logos',
            'active'  => 'clients',
            'clients' => Client::all(),
        ]);
    }

    public function store(): void
    {
        $name = $this->name();
        if ($name === '') {
            Auth::flash('error', 'Please enter the client name.');
            redirect('clients');
        }
        try {
            $path = Upload::logo($_FILES['logo'] ?? []);
        } catch (RuntimeException $e) {
            Auth::flash('error', $e->getMessage());
            redirect('clients');
        }
        Client::create($name, $path);
        Auth::flash('success', "“{$name}” was added to the end of the logo strip.");
        redirect('clients');
    }

    public function update(): void
    {
        $client = Client::find((int)($_POST['id'] ?? 0));
        $name = $this->name();
        if (!$client || $name === '') {
            Auth::flash('error', 'Please enter the client name.');
            redirect('clients');
        }

        $newImage = null;
        if (($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $newImage = Upload::logo($_FILES['logo']);
            } catch (RuntimeException $e) {
                Auth::flash('error', $e->getMessage());
                redirect('clients');
            }
        }
        Client::update((int)$client['id'], $name, $newImage, !empty($_POST['visible']));
        if ($newImage !== null) {
            Upload::delete($client['image']);
        }
        Auth::flash('success', "“{$name}” was updated.");
        redirect('clients');
    }

    public function toggle(): void
    {
        $client = Client::find((int)($_POST['id'] ?? 0));
        if ($client) {
            Client::setVisible((int)$client['id'], !$client['visible']);
            Auth::flash('success', $client['visible'] ? "“{$client['name']}” is now hidden from the site." : "“{$client['name']}” is now shown on the site.");
        }
        redirect('clients');
    }

    public function delete(): void
    {
        $client = Client::find((int)($_POST['id'] ?? 0));
        if ($client) {
            Client::delete((int)$client['id']);
            Upload::delete($client['image']);
            Auth::flash('success', "“{$client['name']}” was removed.");
        }
        redirect('clients');
    }

    /** AJAX: receives ids[] in the new order. */
    public function reorder(): void
    {
        header('Content-Type: application/json');
        $ids = array_filter(array_map('intval', (array)($_POST['ids'] ?? [])));
        if (!$ids) {
            http_response_code(422);
            echo json_encode(['ok' => false]);
            return;
        }
        Client::reorder($ids);
        echo json_encode(['ok' => true]);
    }

    private function name(): string
    {
        return mb_substr(trim((string)($_POST['name'] ?? '')), 0, 150);
    }
}

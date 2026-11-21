<?php
declare(strict_types=1);

final class RequestsController
{
    public function index(): void
    {
        $status = $_GET['status'] ?? null;
        $status = is_string($status) && isset(ContactRequest::STATUSES[$status]) ? $status : null;
        $q      = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        $page   = max(1, (int)($_GET['page'] ?? 1));

        $result = ContactRequest::search($status, $q, $page);

        View::render('admin/requests', [
            'title'   => 'Requests',
            'active'  => 'requests',
            'rows'    => $result['rows'],
            'total'   => $result['total'],
            'page'    => $page,
            'pages'   => max(1, (int)ceil($result['total'] / 20)),
            'status'  => $status,
            'q'       => $q,
            'counts'  => ContactRequest::counts(),
        ]);
    }

    public function show(): void
    {
        $req = $this->findOr404((int)($_GET['id'] ?? 0));

        // Opening a new request moves it to "In review" automatically.
        if ($req['status'] === 'pending' && empty($_GET['keep']) && Auth::can('requests.manage')) {
            ContactRequest::setStatus((int)$req['id'], 'in_review', (int)Auth::user()['id']);
            $req['status'] = 'in_review';
        }

        View::render('admin/request_show', [
            'title'    => 'Request #' . $req['id'],
            'active'   => 'requests',
            'req'      => $req,
            'activity' => ContactRequest::activity((int)$req['id']),
        ]);
    }

    public function status(): void
    {
        $req = $this->findOr404((int)($_POST['id'] ?? 0));
        $status = (string)($_POST['status'] ?? '');
        if (isset(ContactRequest::STATUSES[$status])) {
            ContactRequest::setStatus((int)$req['id'], $status, (int)Auth::user()['id']);
            Auth::flash('success', 'Status changed to “' . ContactRequest::STATUSES[$status] . '”.');
        }
        redirect('requests/show', ['id' => $req['id'], 'keep' => 1]);
    }

    public function reply(): void
    {
        $req  = $this->findOr404((int)($_POST['id'] ?? 0));
        $body = trim(str_replace("\r\n", "\n", (string)($_POST['body'] ?? '')));
        $markHandled = !empty($_POST['mark_handled']) && Auth::can('requests.manage');

        if (mb_strlen($body) < 2) {
            Auth::flash('error', 'Please write a reply before sending.');
            redirect('requests/show', ['id' => $req['id'], 'keep' => 1]);
        }

        $admin = Auth::user();
        $subject = 'Re: ' . $req['subject'];
        $email = $body
            . "\n\n--\n" . $admin['name'] . "\n" . config('mail_from_name') . "\n"
            . "02-26445742 · " . config('mail_from') . "\n" . config('site_url') . "\n\n"
            . '-------- Your message of ' . fmt_date($req['created_at']) . " --------\n"
            . '> ' . str_replace("\n", "\n> ", $req['message']) . "\n";

        $sent = Mailer::send($req['email'], $subject, $email, (string)config('mail_from'));
        ContactRequest::log((int)$req['id'], (int)$admin['id'], 'reply', $body, $sent);

        if ($sent && $markHandled) {
            ContactRequest::setStatus((int)$req['id'], 'handled', (int)$admin['id']);
        }

        if ($sent) {
            Auth::flash('success', 'Your reply was emailed to ' . $req['email'] . '.');
        } else {
            Auth::flash('error', 'The reply was saved, but the email could not be sent from the server. Please check the mail settings in cPanel, or reply from your mailbox.');
        }
        redirect('requests/show', ['id' => $req['id'], 'keep' => 1]);
    }

    public function note(): void
    {
        $req  = $this->findOr404((int)($_POST['id'] ?? 0));
        $body = trim(str_replace("\r\n", "\n", (string)($_POST['body'] ?? '')));
        if ($body === '') {
            Auth::flash('error', 'The note is empty.');
        } else {
            ContactRequest::log((int)$req['id'], (int)Auth::user()['id'], 'note', mb_substr($body, 0, 5000));
            Auth::flash('success', 'Note added.');
        }
        redirect('requests/show', ['id' => $req['id'], 'keep' => 1]);
    }

    private function findOr404(int $id): array
    {
        $req = ContactRequest::find($id);
        if (!$req) {
            Auth::flash('error', 'That request no longer exists.');
            redirect('requests');
        }
        return $req;
    }
}

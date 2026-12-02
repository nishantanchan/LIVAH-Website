<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\Enquiry;

final class EnquiryController extends Controller
{
    public function index(): void
    {
        $status = $this->queryString('status', 20);
        $status = isset(Enquiry::STATUSES[$status]) ? $status : null;

        $this->view('admin/enquiries/index', [
            'title'  => 'Enquiries',
            'status' => $status,
            'list'   => Enquiry::adminList($status, $this->queryInt('page', 1)),
        ], 'admin');
    }

    public function show(int $id): void
    {
        $enquiry = $this->orNotFound(Enquiry::find($id));
        $this->view('admin/enquiries/show', [
            'title'   => 'Enquiry #' . $id,
            'enquiry' => $enquiry,
            'items'   => Enquiry::items($id),
        ], 'admin');
    }

    public function status(int $id): void
    {
        $this->orNotFound(Enquiry::find($id));
        $status = (string) ($_POST['status'] ?? '');
        if (isset(Enquiry::STATUSES[$status])) {
            Enquiry::update($id, ['status' => $status]);
            Session::flash('success', 'Status updated.');
        }
        Response::redirect("admin/enquiries/$id");
    }

    public function destroy(int $id): void
    {
        $this->orNotFound(Enquiry::find($id));
        Enquiry::delete($id);
        Session::flash('success', 'Enquiry deleted.');
        Response::redirect('admin/enquiries');
    }
}

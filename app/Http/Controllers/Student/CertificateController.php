<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\VerifyCertificateRequest;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificates) {}

    /** Danh sách chứng chỉ của tôi */
    public function index(Request $request): View
    {
        return view('student.certificates.index', [
            'certificates' => $this->certificates->listFor($request->user()),
        ]);
    }

    /** Trang chứng chỉ của học viên (xem trước + tải PDF + chia sẻ) */
    public function show(Certificate $certificate): View
    {
        Gate::authorize('view', $certificate);

        return view('student.certificates.show', ['certificate' => $this->certificates->detail($certificate)]);
    }

    public function download(Certificate $certificate): Response
    {
        Gate::authorize('view', $certificate);

        return $this->certificates->download($certificate);
    }

    /** Trang xác minh công khai: ai có mã/QR đều kiểm tra được (form tra cứu gửi ?code=...) */
    public function verify(VerifyCertificateRequest $request): View
    {
        $code = $request->code();

        return view('frontend.certificates.verify', [
            'certificate' => $this->certificates->findForVerification($code),
            'code' => $code,
        ]);
    }
}

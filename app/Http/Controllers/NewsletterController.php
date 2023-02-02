<?php

namespace App\Http\Controllers;

use App\services\Newsletter;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class NewsletterController extends Controller
{
    //
    /**
     * @throws ValidationException
     */
    public function __invoke(Newsletter $newsletter): RedirectResponse
    {
        request()->validate([
            'email' => ['required', 'string', 'email']
        ]);
        try {
            $newsletter->subscribe(request('email'));

        }catch (Exception $exception){
            throw ValidationException::withMessages([
                'email' => 'لم يتم تسجيل البريد الإلكتروني المرسل، أعد المحاولة'
            ]);
        }
        return back()->with('success', 'البريد الإلكتروني بنجاح، راح نعلمك اذا فيه فعالية خلك قريب');
    }
}

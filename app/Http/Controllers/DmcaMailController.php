<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class DmcaMailController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'rights' => ['required', 'string', 'max:2000'],
            'reason' => ['required', 'string', 'max:5000'],
            'links' => ['required', 'string', 'max:12000'],
        ]);

        $links = preg_split('/\R/u', $data['links']);
        $links = array_values(array_filter(
            array_map('trim', $links),
            static fn (string $link): bool => $link !== ''
        ));

        $validator = Validator::make(
            ['links' => $links],
            [
                'links' => ['required', 'array', 'min:1', 'max:50'],
                'links.*' => ['required', 'url:http,https'],
            ],
            [
                'links.required' => 'Enter at least one link.',
                'links.max' => 'Enter up to 50 links per request.',
                'links.*.url' => 'Enter a full HTTP or HTTPS URL on each line.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors(['links' => $validator->errors()->first()])
                ->withInput();
        }

        $body = implode("\n", [
            "Name: {$data['name']}",
            "Email: {$data['email']}",
            '',
            'Rights to the material:',
            $data['rights'],
            '',
            'Reason for requesting removal:',
            $data['reason'],
            '',
            'Reported URLs:',
            implode("\n", array_unique($links)),
        ]);

        try {
            Mail::raw($body, function (Message $message) use ($data): void {
                $message->to('promotions@trendybeatz.com')
                    ->replyTo($data['email'])
                    ->subject($data['subject']);
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'dmca_mail' => 'We could not send your request. Try again or email dmca@trendybeatz.com.',
                ])
                ->withInput();
        }

        return redirect()
            ->to(route('page.dmca') . '#dmca-form')
            ->with('dmca_success', 'Your removal request was submitted for review.');
    }
}
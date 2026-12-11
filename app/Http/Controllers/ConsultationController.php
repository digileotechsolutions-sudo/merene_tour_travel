<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest as Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ConsultationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'country' => ['required', 'string', 'max:100'],
            'otherCountry' => ['nullable', 'string', 'max:100'],
            'help' => ['required', 'string', 'max:600'],
        ]);

        $country = trim($validated['country']);
        if ($country === 'Other country') {
            $country = trim($validated['otherCountry'] ?? '');
            if ($country === '') {
                throw ValidationException::withMessages([
                    'otherCountry' => 'Please enter the country you are interested in.',
                ]);
            }
        }

        Consultation::query()->create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'country_of_interest' => $country,
            'help_needed' => trim($validated['help']),
        ]);

        return redirect()->route('consultation.received', status: 303);
    }
}

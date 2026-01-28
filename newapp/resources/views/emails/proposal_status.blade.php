<x-mail::message>

@php
    $isApproved = Str::contains(strtolower($statusText), 'approved');
    // Get list of proponent names safely
    $proponentNames = $proposal->proponents ? $proposal->proponents->pluck('name')->implode(', ') : 'Research Proponent';
@endphp

@if ($isApproved)
# 🎉 Congratulations!
@else
# 📄 Proposal Reconsidered
@endif

Dear **{{ $proponentNames }}**, 

@if ($isApproved)
Your research proposal titled **“{{ $proposal->title }}”** has been **approved** after a thorough evaluation.

@if (!is_null($average))
Your team achieved an impressive **average score of {{ number_format($average, 2) }}**. Keep up the excellent work and continue striving for academic excellence!
@endif

@if ($pdfError)
**Important Note:** We were unable to generate the Congratulatory Letter PDF for this email. Kindly check your research details at the TUP Saliksik Website for the Congratulatory Letter or ask the URDS Office. The Research Contract Agreement is attached to this email. Please complete and review the contract, and submit the hard copy for compliance.
@else
📎 **Note:** The Congratulatory Letter and the Research Contract Agreement are attached to this email. Please complete and review the contract, and submit the hard copy for compliance.
@endif

@else
We have reviewed your proposal titled **“{{ $proposal->title }}”** and it has been **returned for revision**. Please review the feedback and know that proposals that has been for reconsideration will still have a chance to resubmit for the next research colloquium.
@endif


Thanks and regards,  
**TUP Saliksik**  
Technological University of the Philippines

</x-mail::message>

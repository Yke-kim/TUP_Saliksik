@extends('layouts.app')

@section('title', 'TUP-Saliksik')

@section('content')
   <div style="padding: 70px;">
    <div style="max-width: 1600px; margin: auto; display: flex; align-items: center; justify-content: center; gap: 40px; flex-wrap: wrap;">
        <!--logo -->
        <div style="flex: 1; text-align: center;">
            <img src="{{ asset('images/TUPSaliksik2.png') }}" alt="TUP Saliksik Logo" style="max-width: 600px; width: 100%;">
            <h3 style="color: #1b2945; font-weight: 600; margin-top: 0px;">Research Monitoring and Management System</h3>
        </div>

        <!-- description -->
        <div style="flex: 1; color: #000000ff; font-size: 22px; text-align: justify;">
            <p><strong>TUP Saliksik:</strong> A Web-Based Research Monitoring and Management System for the Technological University of the Philippines.</p>
            <p>The system was developed in response to the difficulties encountered by the University Research and Development Services (URDS) in organizing research submissions through manual and spreadsheet-based approaches. Recognizing the need for a more efficient, transparent, and accessible approach, the team created TUP Saliksik, which streamlines the entire research procedure, from proposal submission to review, monitoring, and reporting.</p>
            <p>TUP Saliksik demonstrates the university's dedication to digital innovation and academic excellence in research.</p>
            <p>Developed by Anakin A. Angeles, Jeremiah A. Enriquez, Mikeky N. Monje, John Michael Pamen, and Jhun S. Pedraza with the guidance of Prof. Peragrino B. Amador Jr.</p>
        </div>
    </div>
</div>
@endsection

{{-- TUPSaliksik 2025 Created by
        Angeles, Anakin A.
        Enriquez, Jeremiah A.
        Monje, Mikeky N.
        Pamen, John Michael
        Pedraza, Jhun S. --}}
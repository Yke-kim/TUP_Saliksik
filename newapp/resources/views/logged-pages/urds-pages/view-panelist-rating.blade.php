@extends('layouts.app')

@section('title', 'View Panelist Rating')

@section('content')

<x-back-button :href="route('urds.view.a.proposal', $proposal->slug)" />

<div class="container bg-white p-4 rounded shadow">

    {{-- Header --}}
    <table class="table table-bordered align-middle" style="width:100%; border: 1px solid #000;">
        <tr>
            <!-- LEFT: LOGO -->
            <td style="width: 15%; text-align:center;">
                <img src="{{ asset('images/tuplogo2.png') }}" alt="TUP Logo" style="width:180px; height:auto;">
            </td>

            <!-- CENTER: UNIVERSITY INFO -->
            <td style="width: 55%; text-align:center; line-height:1.2;">
                <h3 class="fw-bold mb-1">TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES</h3>
                <p class="mb-0">{{ $systemData['location']->content }}</p>
                <p class="mb-0">Tel No. {{ $systemData['tel_no']->content }} | Fax No. {{ $systemData['fax_no']->content }}</p>
                <p class="mb-0">Email: {{ $systemData['email']->content }} | Website: {{ $systemData['website']->content }}</p>
            </td>

            <!-- RIGHT: INDEX/INFO TABLE -->
            <td style="width: 30%; padding:0;">
                <table class="table table-bordered mb-0" style="border-color:#000;">
                    <tr>
                        <td>Index No.</td>
                        <td>{{ $systemData['index_no']->content }}</td>
                    </tr>
                    <tr>
                        <td>Issue No.</td>
                        <td>{{ $systemData['issue_no']->content }}</td>
                    </tr>
                    <tr>
                        <td>Revision No.</td>
                        <td>{{ str_pad($rating->version, 2, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td>Date</td>
                        <td>{{ now()->format('mdY') }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- SECOND ROW -->
        <tr>
            <td class="text-center fw-bold" style="width:15%; text-align: center;"><strong>VRE-URD</strong></td>
            <td class="text-center fw-bold" style="width:55%; text-align: center;"><strong>RUBRICS FOR RESEARCH COLLOQUIUM</strong></td>
            
            <!-- RIGHT SIDE: PAGE / QAC NO -->
            <td style="width:30px; padding:0;">
                <table class="table table-bordered mb-0" style="border-color:#000;">
                    <tr>
                        <td>Page</td>
                        <td>1 / 1</td>
                    </tr>
                    <tr>
                        <td>QAC No.</td>
                        <td>CC-{{ now()->format('mdY') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>


    {{-- Personal Info --}}
    <br>
    <table class="table table-bordered mb-4">
        <tbody>
            <tr>
                <td><strong>Campus</strong></td>
                <td>{{ $proposal->user->campus->campus_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>College/Department</strong></td>
                <td>{{ $proposal->user->college->college_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Research Title</strong></td>
                <td colspan="3">{{ $proposal->title }}</td>
            </tr>
            <tr>
                <td><strong>Proponent/s</strong></td>
                <td colspan="3">
                    @foreach ($proposal->proponents as $proponent)
                        {{ $proponent->name }}@if(!$loop->last), @endif
                    @endforeach
                </td>
            </tr>
            <tr>
                <td><strong>Session</strong></td>
                <td colspan="3">{{ $proposal->thematic_area->area ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>
    <br>

    {{-- Direction --}}
    <p><strong>Direction:</strong> Using the criteria below, kindly rate the extent of your agreement on the quality and feasibility of the proposed reseach program/project/study with 5 and 1 as the highest and lowest scores, respectively.</p>

    {{-- Criteria Scores --}}
    <br>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Criteria</th>
                <th style="width: 15%">Rating</th>
            </tr>
        </thead>
        <tbody>
            @php $rowIndex = 1; @endphp
            @foreach ($rating->criteriaScores as $score)
                @if ($score->criterias)
                    <tr>
                        <td>{{ $rowIndex++ }}. {{ $score->criterias->criteria }}</td>
                        <td class="text-center" style="text-align: center;">{{ $score->score }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    <br>
    {{-- Average Rating --}}
    <table class="table table-bordered mt-4">
        <tbody>
            <tr>
                <td><strong>Average Rating</strong></td>
                <td>{{ number_format($rating->average_rating, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Final Evaluation</strong></td>
                <td>{{ $rating->interpretations->final_interpretation ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Rating Legend --}}
    <div class="mt-3">
        <h5 class="fw-bold">Rating Legend:</h5>
        @foreach ($ratingLegend as $legend)
            <span>{{ $legend->score }} = {{ $legend->description }}@if(!$loop->last), @endif</span>
        @endforeach

        <h5 class="fw-bold">Final Evaluation Interpretation:</h5>
        <table>
            <tbody>
                @foreach ($interpretations as $interpret)
                    <tr>
                        <td>{{ number_format($interpret->start_range, 2) }} – {{ number_format($interpret->end_range, 2) }} = </td>
                        <td>{{ $interpret->final_interpretation }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Comments --}}
    <br>
    <div class="mt-4">
        <table>
            <tbody>
                <tr>
                    <td><strong>Comments/Suggestions:</strong></td>
                    <td>{{ $rating->comments ?? 'No comments.' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <br>

    {{-- Signatories --}}
    <div class="mt-5">
        <table class="table table-borderless text-center">
            <tbody>
                <tr>
                    <td>Evaluated by:</td>
                    <td><u>{{ $rating->panelists->first_name }} {{ $rating->panelists->last_name }}</u><br>
                        <span>Panelist</span><br><br>
                    </td>
                </tr>
                <tr>
                    <td>Verified by:</td>
                    <td><u>{{ $systemData['chairman_of_judges']->content }}</u><br>
                        <span>Chairman of Judges</span><br><br>
                    </td>
                </tr>
                <tr>
                    <td>Approved by:</td>
                    <td><u>{{ $systemData['urds_director']->content }}</u><br>
                        <span>URDS Director/ADRE</span><br><br>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection

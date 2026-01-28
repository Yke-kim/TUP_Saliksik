<!DOCTYPE html>
<html>
<head>
    <title>Research Colloquium Form</title>

    <style>

    @page {
        size: A4 portrait; 
        margin-bottom: .5in; 
        margin-left: .7in; 
        margin-right: .7in;
    }

    body {
        background: white !important;
        font-family: Arial, sans-serif;
        font-size: 9px;
        line-height: 1.15;
        color: black;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        counter-reset: page;
        margin-top: 130px !important;
    }

    .btn, .navbar, .alert, .back-button {
        display: none !important;
    }


    .legend-content td {
     border: none !important;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid black;
        margin-bottom: 2px;
        page-break-inside: avoid;
    }

    th, td {
        border: 1px solid black;
        padding: 2px 4px;
        vertical-align: top;
        font-size: 9pt;
    }

    h3, p {
        margin: 0;
        padding: 0;
        font-size: 9pt;
    }
    
    p {
        margin-bottom: 2px;
    }

    .center {
        text-align: center;
    }

    .no-border td, .no-border th {
        border: none !important;
    }

    .criteria-table {
        font-size: 9pt;
    }

    .criteria-table td:first-child {
        width: 85%;
    }

    .criteria-table td:last-child {
        text-align: center;
        width: 15%;
    }

    .comments-table {
        margin-top: 10px; 
    }


    .signature-table td {
        border: none;
        padding-top: 15px; 
        vertical-align: bottom; 
    }

    .signature-table td:first-child {
        text-align: left; 
        width: 25%;
    }

    .signature-table td:last-child {
        text-align: center; 
    }

    .signature-line {
        display: inline-block;
        width: 80%; 
        border-bottom: 1px solid black;
        padding-bottom: 2px;
        font-weight: bold;
        margin-top: 10px;
    }

    .signature-title {
        font-size: 9px;
    }

     .fw-bold {
       font-weight: bold;
       font-size: .8rem;
    }

     .header-table img {
       width: 120px;
       height: auto;
       display: block;
       margin-left: auto;
       margin-right: auto;
    }

     .small-text {
      font-size: 9px;
    }

    .direction-text {
        
       font-size: 9pt !important;
    }

    .header-table td {
        vertical-align: middle;
        text-align: center;
        }
    
    .pdf-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 10px; /* Adjust if needed */
        z-index: 10;
    }

    .page-number:before {
        content: "Page " counter(page);
    }
    </style>
</head>

<body>
    {{-- ================= HEADER ================= --}}
    <div class="pdf-header">
        <table class="header-table">
            <tr>
                <td style="width: 15%; text-align: center;">
                    <img src="{{ public_path('images/tuplogo2.png') }}" alt="TUP Logo">
                </td>
                <td class="center" style="width: 55%;">
                    <h3 class="fw-bold">TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES</h3>
                    <p>{{ $systemData['location']->content }}</p>
                    <p class="small-text">
                        Tel No. {{ $systemData['tel_no']->content }} | Fax No. {{ $systemData['fax_no']->content }} <br>
                        Email: {{ $systemData['email']->content }} | Website: {{ $systemData['website']->content }}
                    </p>
                </td>
                <td style="width: 35%; border: none !important; padding: 0;" >
                    <table style="font-size: 9pt;">
                        <tr><td style="">Index No.</td><td>{{ $systemData['index_no']->content }}</td></tr>
                        <tr><td>Issue No.</td><td>{{ $systemData['issue_no']->content }}</td></tr>
                        <tr><td>Revision No.</td><td>{{ str_pad($rating->version, 2, 0, STR_PAD_LEFT) }}</td></tr>
                        <tr><td>Date</td><td>{{ $rating->updated_at->format('mdY') }}</td></tr>
                    </table>
                </td>
                </tr>
                <tr>
                    <td class="center fw-bold">VRE-URD</td>
                    <td class="center fw-bold">RUBRICS FOR RESEARCH COLLOQUIUM</td>
                    <td style="padding: 0;">
                        <table>
                            <tr><td style="width: 44% !important;">Page</td><td class="page-number"><div class="page-number" style="display: none;"></div></td></tr>
                            <tr><td>QAC No.</td><td>CC-{{ now()->format('mdY') }}</td></tr>
                        </table>
                    </td>
                </tr>
        </table>
    </div>

    {{-- ================= PROPOSAL INFO ================= --}}
    <table>
        <tr><td style="background-color: black; color: white; width: 120px;"><strong>Campus</strong></td><td>{{ $proposal->user->campus->campus_name ?? 'N/A' }}</td></tr>
        <tr><td style="background-color: black; color: white; width: 120px;"><strong>College/Department</strong></td><td>{{ $proposal->user->college->college_name ?? 'N/A' }}</td></tr>
        <tr><td style="background-color: black; color: white; width: 120px;"><strong>Research Title</strong></td><td>{{ $proposal->title }}</td></tr>
        <tr>
            <td style="background-color: black; color: white; width: 120px;"><strong>Proponent/s</strong></td>
            <td>
                @foreach ($proposal->proponents as $proponent)
                    {{ $proponent->name }}@if(!$loop->last), @endif
                @endforeach
            </td>
        </tr>
        <tr><td style="background-color: black; color: white; width: 120px;"><strong>Session</strong></td><td>{{ $proposal->thematic_area->area ?? 'N/A' }}</td></tr>
    </table>

    {{-- ================= DIRECTIONS ================= --}}
    <p class="fw-bold direction-text" style="font-size: 9pt; margin-top: 10px">Direction:</p>
    <p class="direction-text" style="text-align: justify; font-size: 9pt; margin-bottom: 10px;"> 
        Using the criteria below, kindly rate the extent of your agreement on the quality and feasibility of the proposed
        research program/project/study with 5 and 1 as the highest and lowest scores, respectively.
    </p>

    {{-- ================= CRITERIA ================= --}}
    <table class="criteria-table">
        <thead>
            <tr>
                <th style="background-color: black; color: white;">Criteria</th>
                <th style="background-color: black; color: white;">Rating</th>
            </tr>
        </thead>
        <tbody>
            @php $num = 1; @endphp
            @foreach ($rating->criteriaScores as $score)
                @if ($score->criterias)
                    <tr>
                        <td>{{ $num++ }}. {{ $score->criterias->criteria }}</td>
                        <td>{{ $score->score }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- ================= AVERAGE ================= --}}
    <table style="width: 100%; border-collapse: collapse; margin-top: -5px;">
        <tr style="background-color: black; color: white;">
            <td style="width: 85%; text-align: right; padding: 6px 8px;">
                <strong>Average Rating</strong>
            </td>
            <td style="width: 15%; text-align: center; padding: 6px 8px;">
                {{ number_format($rating->average_rating, 2) }}
            </td>
        </tr>
    </table>

    <table style="width: 100%; border-collapse: collapse; margin-top: -3px;">
        <tr style="background-color: #666767; color: white;">
            <td style="width: 17%; padding: 6px 8px;">
                <strong>Final Evaluation</strong>
            </td>
            <td style="width: 83%; padding: 6px 8px;">
                {{ $rating->interpretations->final_interpretation ?? 'N/A' }}
            </td>
        </tr>
    </table>


    {{-- ================= LEGEND ================= --}}
    <p class="fw-bold mt-2" style="font-size: 9pt; margin-top: 10px;">Rating Legend:</p>
    <p class="legend-content"> 
        @foreach ($ratingLegend as $legend)
            {{ $legend->score }} = {{ $legend->description }}@if(!$loop->last); @endif
        @endforeach
    </p>

    {{-- ================= FINAL INTERPRETATION ================= --}}
    <p class="fw-bold mt-2" style="font-size: 9pt; margin-top: 10px; margin-bottom: 5px;">Final Evaluation Interpretation:</p>
    <table class="legend-content" style="border: none !important;"> 
        @foreach ($interpretations as $interpret)
            <tr style="border: none !important;">
               <td style="border: none !important; width: 12%; font-size: 9pt !important;">{{ number_format($interpret->start_range, 2) }} - {{ number_format($interpret->end_range, 2) }} =</td>
               <td style="border: none !important; font-size: 9pt !important;"> {{ $interpret->final_interpretation }}</td>
            </tr>
        @endforeach
    </table>

    {{-- ================= COMMENTS ================= --}}
    <table class="comments-table"> 
        <tr>
            <td style="width: 20%;"><strong>Comments/Suggestions</strong></td>
            <td style="width: 80%;">{{ $rating->comments ?? 'No comments.' }}</td>
        </tr>
    </table>

    {{-- ================= SIGNATORIES ================= --}}
 
    <table class="signature-table" style="border: none !important;">
        <tr>
            <td style="width: 10% !important;">Evaluated by:</td>
            <td style="width: 85% !important;">
                <span class="signature-line">{{ $rating->panelists->first_name }} {{ $rating->panelists->last_name }}</span><br>
                <span class="signature-title">Panelist</span>
            </td>
        </tr>
        <tr>
            <td style="margin-bottom: -10px !important">Verified by:</td>
            <td style="margin-bottom: -10px !important">
                <span class="signature-line">{{ $systemData['chairman_of_judges']->content }}</span><br>
                <span class="signature-title">Chairman of Judges</span>
            </td>
        </tr>
        <tr> 
            <td style="margin-bottom: -10px !important">Approved by:</td>
            <td style="margin-bottom: -10px !important">
                <span class="signature-line">{{ $systemData['urds_director']->content }}</span><br>
                <span class="signature-title">URDS Director/ADRE</span>
            </td>
        </tr>
    </table>


</body>
</html>


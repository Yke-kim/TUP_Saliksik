<!DOCTYPE html>
<html>
<head>
    <title>Congratulatory Letter</title>

    <style>
        
        @page {
            size: auto;
            margin-top: 1.2in; 
            margin-bottom: 1.2in; 
            margin-left: 1in; 
            margin-right: .7in;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 0; }

        .line-field {
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 100%;
            padding-bottom: 2px;
        }

        .pdf-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            text-align: center;
        }

        .pdf-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .page-number:before {
            content: "Page " counter(page);
        }
    </style>
</head>

<body>

<div class="pdf-header" style="margin-top: -100px;">
    <table>
        <tr>
            <td style="width: 10%; text-align: center;">
                <img src="{{ public_path('images/tuplogo2.png') }}" width="110">
            </td>

            <td style="text-align: center;">
                <h3 style="margin:0;">TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES</h3>
                <h4 style="margin:0;">UNIVERSITY RESEARCH AND DEVELOPMENT SERVICES</h4>
                <p style="margin:0; font-size: 11px;">{{ $letterData['location'] }}</p>
                <p style="margin:0; font-size: 11px;">
                    Tel No. {{ $letterData['tel_no'] }} | Fax No. {{ $letterData['fax_no'] }} <br>
                    Email: {{ $letterData['email'] }} | Website: {{ $letterData['website'] }}
                </p>
            </td>

            <td style="width: 10%; text-align: center;">
                <img src="{{ public_path('images/URDSLOGO.png') }}" width="70">
            </td>
        </tr>
    </table>
    <hr>
</div>

<div class="line-field">
    <table>
        <tr>
            <td style="width: 10%;">Date:</td>
            <td>{{ $letterData['dateToday'] }}</td>
        </tr>

        <tr><td colspan="2" style="height: 12px;"></td></tr>

        <tr>
            <td>For:</td>
            <td>
                <strong>{!! $proposal->proponents ? $proposal->proponents->pluck('name')->implode('<br>') : '' !!}</strong>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>Faculty Researchers</td>
        </tr>

        <tr><td colspan="2" style="height: 12px;"></td></tr>

        <tr>
            <td>Re:</td>
            <td>
                <strong>RESULTS OF THE SUBMITTED RESEARCH PROPOSALS FOR UNIVERSITY RESEARCH AND EXTENSION COUNCIL FUNDED RESEARCH</strong>
            </td>
        </tr>
    </table>
</div>

<br>

<p>Dear Proponents,</p>

<p><i><strong>Pagbati para sa Pagsasaliksik, Pagseserbisyo at Pagsisipi Para sa Bayan!</strong></i></p>

<p style="text-align: justify;">
    The undersigned is very pleased to inform you that the University Research and Extension Council (UREC) has approved your research project entitled 
    “<strong>{{ $proposal->title }}</strong>”.
</p>

<p>Below are the project details:</p>

<table style="width: 80%; margin: 0 auto; text-align: center;">
    <tr>
        <td style="width: 30%;"><strong>Project Duration:</strong></td>
        <td><strong><span class="line-field"> {{ $letterData['projectDuration'] }} Months </span></strong></td>
    </tr>
    <tr>
        <td><strong>Approved Budget:</strong></td>
        <td><strong><span class="line-field"> PHP {{ number_format($letterData['approvedBudget'],2) }} </span></strong></td>
    </tr>
    <tr>
        <td><strong>Date of Approval:</strong></td>
        <td><strong><span class="line-field"> {{ $letterData['dateOfApproval'] }} </span></strong></td>
    </tr>
</table>

<br>

<p style="text-align: justify;">Attached herewith is the duly signed and approved Research Contract for your reference and documentation.</p>

<p style="text-align: justify;">To facilitate implementation and disbursement of funds, the following documents are required and either have been submitted or are in process:</p>

<ul>
    <li>Research Detailed Proposal</li>
    <li>Research Plan (Gantt Chart)</li>
    <li>Project Procurement Management Plan (PPMP)</li>
    <li>Purchase Request Form</li>
    <li>For Travel-Related Activities (if applicable):
        <ul>
            <li>Proposed Itinerary of Travel</li>
            <li>Draft Travel Order</li>
        </ul>
    </li>
    <li>Other relevant supporting documents as may be required </li>
</ul>

<p style="text-align: justify;">The undersigned will appreciate it if you could send the said documents to the URDS Office at the soonest possible time. Kindly ensure that all required forms and requests are submitted <strong> on or before {{ $letterData['dateOfSubmission'] ?? '(Date of Submission)' }}</strong>, in time for the release of necessary materials for the conduct of the project. If you already have submitted the abovementioned documents, kindly disregard the deadline of submission.</p>

<p style="text-align: justify;">In accordance with the terms of the <strong>Research Contract</strong>, you are reminded to <strong>submit quarterly accomplishment reports</strong> to the <strong>University Research and Development Services (URDS)</strong> for monitoring, compliance, and evaluation purposes. Should you need further assistance, please contact us at <u>{{ $letterData['email'] }}</u>.</p> 

<p style="text-align: justify;">Thank you for your dedication to advancing the university’s research goals and contributing to its vision of academic excellence.</p> 

<p style="font-style: italic;">Sama sama po nating <strong>TUP</strong>arin ang isang matatag, maginhawa at panatag na bukas sa pamamagitan ng <strong>Saliksik, Serbisyo </strong> at <strong>Sipi</strong> para sa Bayan.</p> 

<br>

<p>Respectfully yours,</p>

<div style="height: 50px; width: 200px;">
    <img src="{{ $letterData['directorSign'] }}" alt="Vice President for Research and Extension E-Sign" style="height: 50px; width: 200px;">
</div>
<p><strong>{{ $letterData['directorName'] }}</strong><br>
Director, URDS</p>

<br>

<p>In full support and cooperation:</p>

<div style="height: 50px; width: 200px;">
    <img src="{{ $letterData['vpSign'] }}" alt="Vice President for Research and Extension E-Sign" style="height: 50px; width: 200px;">
</div>
<p><strong>{{ $letterData['vpName'] }}</strong><br>
Vice President for Research and Extension</p>

<div class="pdf-footer" style="margin-bottom: -90px;">
   
    <table style="width: 90%; border-collapse: collapse;  margin: 0 auto; text-align: center;">
        <tr>
            <!-- LEFT SIDE: DETAILS TABLE -->
            <td style="width: 80%; vertical-align: top;">

                <table style="width: 100%; border-collapse: collapse; font-size: 7px;">
                    <tr style="border: 0.5px solid black;">
                        <td style="border-right: 0.5px solid black; padding: 2px 4px; width: 15%;">Reference Name</td>
                        <td style="border-right: 0.5px solid black; padding: 2px 4px; width: 35%;">{{ $letterData['directorName'] ?? '' }}</td>
                        <td style="border-right: 0.5px solid black; padding: 2px 4px; width: 15%;">Page No.</td>
                        <td style="padding: 2px 4px; width: 35%;" class="page-number">
                            <div class="page-number" style="display: none;"></div>
                        </td>
                    </tr>

                    <tr style="border: 0.5px solid black;">
                        <td style="border-right: 0.5px solid black; padding: 2px 4px;">Index No.</td>
                        <td style="border-right: 0.5px solid black; padding: 2px 4px;">{{ $letterData['indexNo'] ?? 'REF-QAA-INT-SCT-R04-' . now()->format('mdY') }}</td>
                        <td style="border-right: 0.5px solid black; padding: 2px 4px;">Transaction ID</td>
                        <td style="padding: 2px 4px;">{{ $letterData['transactionId'] ?? 'URD-COM-INT-HCG' . now()->format('mdY-hA') }}</td>
                    </tr>
                </table>

            </td>

            <!-- RIGHT SIDE: IMAGE -->
            <td style="width: 10%; text-align: right; vertical-align: middle;">
                <img src="{{ $letterData['footerPic'] }}" width="50" height="40">
            </td>
        </tr>
    </table>

    <p style="font-size: 8px; text-align: justify; margin: 3px auto 0 auto; width: 100%; padding-top: 3px;">
        <i>Confidentiality Notice: This communication, including any attachments, is intended solely for the addressee(s) and may contain confidential and/or privileged information. Unauthorized review, use, disclosure, or distribution is prohibited. If you are not the intended recipient, please contact the sender and delete all copies of the original message. Any unauthorized use or distribution of this communication may be subject to legal consequences.</i>
    </p>
</div>

</body>
</html>

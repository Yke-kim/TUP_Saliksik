<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @if($existingRating)
        <title>Update Research Rating</title>
    @else
        <title>Research Colloquium</title>
    @endif
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/scss/main.scss', 'resources/js/app.js'])
</head>
<body class="panelist-rating">

<div class="panelist-rating-wrapper">
    <!-- Left side: iframe -->
    <div class="rating-iframe-container">
        <iframe src="{{ route('files.view.panelist', $proposalFile->slug) }}"></iframe>
    </div>

    <!-- Right side: form -->
    <div class="rating-form-container"  >
        <div class="rating-form-inner">
            <a href="{{ route('panelist-dashboard') }}" id="panelist-back">
                &#60; Back
            </a>

            @if($existingRating)
                <form action="{{ route('panelist.update.rating', $proposal->id) }}" method="POST" enctype="multipart/form-data" class="rating-form">
                    @method('PUT')
                    @csrf
                    <h2 class="form-heading">Update Research Rating for Research Colloquium {{ now()->format('Y') }}</h2>
            @else
                <form action="{{ route('panelist.submit.rating', $proposal->id) }}" method="POST" enctype="multipart/form-data" class="rating-form">
                    @csrf
                    <h2 class="form-heading">Research Colloquium {{ now()->format('Y') }}</h2>
            @endif

            <!-- Header Table -->

            <table class="header-table">
                <tr>
                    <td class="header-logo">
                        <img src="{{ asset('images/tuplogo2.png') }}" alt="TUP Logo">
                    </td>

                    <td class="header-info">
                        <h3 class="fw-bold mb-1">TECHNOLOGICAL UNIVERSITY OF THE PHILIPPINES</h3>
                        <p>{{ $systemData['location']->content }}</p>
                        <p>Tel No. {{ $systemData['tel_no']->content }} | Fax No. {{ $systemData['fax_no']->content }}</p>
                        <p>Email: {{ $systemData['email']->content }} | Website: {{ $systemData['website']->content }}</p>
                    </td>

                    <td class="header-right">
                        <table class="inner-header-table">
                            <tr class="third-row-header">
                                <td>Index No.</td>
                                <td>{{ $systemData['index_no']->content }}</td>
                            </tr>
                            <tr class="third-row-header">
                                <td>Issue No.</td>
                                <td>{{ $systemData['issue_no']->content }}</td>
                            </tr>
                            <tr class="third-row-header">
                                <td>Revision No.</td>
                                <td>{{ str_pad($existingRating->version ?? 0, 2, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr class="third-row-header">
                                <td>Date</td>
                                <td>{{ now()->format('mdY') }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr class="table-divider-row">
                    <td class="text-center" id="second-row-text"><strong>VRE-URD</strong></td>
                    <td class="text-center" id="second-row-text"><strong>RUBRICS FOR RESEARCH COLLOQUIUM</strong></td>
                    <td class="header-right">
                        <table class="inner-header-table">
                            <tr class="third-row-header">
                                <td>Page</td>
                                <td>1 / 1</td>
                            </tr>
                            <tr class="third-row-header">
                                <td>QAC No.</td>
                                <td>CC-{{ now()->format('mdY') }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            {{-- RESEARCH PROPOSAL DETAILS --}}
            <table class="research-proposal-details-table">
                <tr>
                    <th>Campus:</th>
                    <td>{{ $proposal->user && $proposal->user->campus ? $proposal->user->campus->campus_name : 'N/A' }}</td>
                </tr>
                <tr>
                    <th>College/Department:</th>
                    <td>{{ $proposal->user && $proposal->user->college ? $proposal->user->college->college_name : 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Research Title:</th>
                    <td>{{ $proposal->title }}</td>
                </tr>
                <tr>
                    <th>Proponent/s:</th>
                    <td>{{ $proposal->proponents->pluck('name')->join(', ') }}</td>
                </tr>
                <tr>
                    <th>Session:</th>
                    <td>{{ $proposal->thematic_area->area }}</td>
                </tr>
            </table>

            {{-- DIRECTION --}}
            <div class="rating-legend-container">
                <p><strong>Direction:</strong> {{ $systemData['direction']->content }}</p>
            </div>

            {{-- RATING LEGEND --}}
            <div class="rating-legend-container">
                <div>
                    <p><strong>Rating Legend:</strong></p>

                </div>
                <ul class="rating-legend">
                    @foreach($ratingLegends as $legend)
                        <li>{{ $legend->score }} = {{ $legend->description }}</li>
                    @endforeach
                </ul>
            </div>


            {{-- RATING TABLE / CRITERIA --}}

            <table class="rating-table">
                <thead>
                    <tr>
                        <th colspan="3">Criteria</th>
                        <th style="width: 25%">Rating</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    @foreach($criterias as $index => $criteria)
                        <tr>
                            <td colspan="3">{{ $index+1 }}. {{ $criteria->criteria }}</td>
                            <td class="rating-select-cell">
                                <select name="scores[{{ $criteria->id }}]" class="form-control score-select" required>
                                    <option value="" hidden>-- Select --</option>
                                    @foreach($ratingLegends as $legend)
                                        <option value="{{ $legend->score }}"
                                            @if(isset($existingScores[$criteria->id]) && $existingScores[$criteria->id] == $legend->score) selected @endif>
                                            {{ $legend->score }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end"><strong>Average Rating:</strong></td>
                        <td id="average-rating">{{ $existingRating->average_rating ?? 0 }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Final Evaluation:</strong></td>
                        <td id="final-evaluation">
                            @if(isset($existingRating->interpretation) && $existingRating->interpretation)
                                {{ $existingRating->interpretation->final_interpretation }}
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- FINAL EVALUATION INTERPRETATION --}}

            <table class="interpretation-table">
                <thead>
                    <tr>
                        <th colspan="4" class="final-eval-text">Final Evaluation Interpretation:</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($interpretations as $interpretation)
                        <tr>
                            <td>{{ number_format($interpretation->start_range, 2) }} - {{ number_format($interpretation->end_range, 2) }}</td>
                            <td colspan="3">{{ $interpretation->final_interpretation }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><strong>Comments/Suggestions:</strong></td>
                        <td colspan="3">
                            <textarea name="comment" class="panelist-comment-box" placeholder="Input comments or suggestions here.">{{ old('comment', $existingRating->comments ?? '') }}</textarea>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="proceed-check">
                <input type="checkbox" id="proceed-checkbox" required>
                 <strong>Note: </strong>
                <span class="span-proceed">By checking this box, I confirm that the rating is validated.</span>
            </div>

            @if($existingRating)
                <button id="submit-btn" type="submit" class="btn btn-primary btn-submit" disabled>Update Rating</button>
            @else
                <button id="submit-btn" type="submit" class="btn btn-primary btn-submit" disabled>Submit Rating</button>
            @endif
        </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selects = document.querySelectorAll(".score-select");
        const avgRatingEl = document.getElementById("average-rating");
        const finalEvalEl = document.getElementById("final-evaluation");

        const interpretations = @json($interpretations->map(function($i) {
            return [
                'start' => $i->start_range,
                'end' => $i->end_range,
                'label' => $i->final_interpretation
            ];
        }));

        function calculateAverage() {
            let total = 0, count = 0;

            selects.forEach(select => {
                if (select.value) {
                    total += parseInt(select.value);
                    count++;
                }
            });

            const average = count > 0 ? (total / count).toFixed(2) : 0;
            avgRatingEl.textContent = average;

            let finalEval = "N/A";
            interpretations.forEach(range => {
                if (average >= range.start && average <= range.end) {
                    finalEval = range.label;
                }
            });

            finalEvalEl.textContent = finalEval;
        }

        calculateAverage();
        selects.forEach(select => select.addEventListener("change", calculateAverage));
    });
</script>

</body>
</html>

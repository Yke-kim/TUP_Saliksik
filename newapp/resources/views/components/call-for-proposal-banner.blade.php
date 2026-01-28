<div class="slideshow-container">
    {{-- radio buttons --}}
    @foreach ($announcementImages as $index => $image)
        <input type="radio" name="slide" id="slide{{ $index+1 }}" {{ $index == 0 ? 'checked' : '' }}>
    @endforeach

    <div class="slides">
        {{-- real slides --}}
        @foreach ($announcementImages as $index => $image)
            <div class="slide">
                @auth
                    @if ($image->call_for_proposals_id === null)
                        {{-- If no call_for_proposal_id, go to the link specified --}}
                        <a href="{{ $image->link }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Slide {{ $index+1 }}">
                        </a>
                    @else
                        {{-- Logged in & call_for_proposal_id exists → go directly to submission tab --}}
                        <a href="{{ route('proposal-pages.submit-proposal') }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Slide {{ $index+1 }}">
                        </a>
                    @endif
                @endauth

                @guest
                    @if ($image->call_for_proposals_id === null)
                        {{-- If no call_for_proposal_id, go to the link specified --}}
                        <a href="{{ $image->link }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Slide {{ $index+1 }}">
                        </a>
                    @else
                        {{-- Guest & call_for_proposal_id exists → force login --}}
                        <a href="{{ route('login') }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Slide {{ $index+1 }}">
                        </a>
                    @endif
                @endguest
            </div>
        @endforeach

        {{-- duplicate first slide at the end --}}
        @if(count($announcementImages) > 0)
            <div class="slide">
                @auth
                    @if ($announcementImages[0]->call_for_proposal_id === null)
                        <a href="{{ $announcementImages[0]->link }}">
                            <img src="{{ asset('storage/' . $announcementImages[0]->image_path) }}" alt="Slide 1 (duplicate)">
                        </a>
                    @else
                        <a href="{{ route('proposal-pages.submit-proposal') }}">
                            <img src="{{ asset('storage/' . $announcementImages[0]->image_path) }}" alt="Slide 1 (duplicate)">
                        </a>
                    @endif
                @endauth

                @guest
                    @if ($announcementImages[0]->call_for_proposal_id === null)
                        <a href="{{ $announcementImages[0]->link }}">
                            <img src="{{ asset('storage/' . $announcementImages[0]->image_path) }}" alt="Slide 1 (duplicate)">
                        </a>
                    @else
                        <a href="{{ route('login') }}" onclick="alert('Please log in or register to submit a proposal.');">
                            <img src="{{ asset('storage/' . $announcementImages[0]->image_path) }}" alt="Slide 1 (duplicate)">
                        </a>
                    @endif
                @endguest
            </div>
        @endif
    </div>

    {{-- Arrows (global, not per slide) --}}
    <div class="navigation-arrows">
        <label class="prev">&#9001;</label>
        <label class="next">&#9002;</label>
    </div>

    {{-- Dots --}}
    <div class="navigation-manual">
        @foreach ($announcementImages as $index => $image)
            <label for="slide{{ $index+1 }}" class="manual-btn"></label>
        @endforeach
    </div>
</div>

<style>
  /* Dynamic width */
  .slides {
      width: {{ count($announcementImages) + 1 }}00%; /* +1 for duplicate */
  }
  .slide {
      width: calc(100% / {{ count($announcementImages) + 1 }});
  }

  /* Dynamic slide positions */
  @foreach ($announcementImages as $index => $image)
      #slide{{ $index+1 }}:checked ~ .slides {
          margin-left: -{{ $index * 100 }}%;
      }
  @endforeach
</style>

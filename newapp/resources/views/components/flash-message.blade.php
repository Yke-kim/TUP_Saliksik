@if((session($key) || ($errors->any() && $showErrors)))

    <div class="flash-popup-overlay" id="flash-overlay">

        <div class="flash-popup-content">

            <button class="flash-popup-close">&times;</button>

            @if(session($key))
                <div class="alert alert-success">
                    {{ session($key) }}
                </div>
            @endif

            @if($errors->any() && $showErrors)
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
@endif
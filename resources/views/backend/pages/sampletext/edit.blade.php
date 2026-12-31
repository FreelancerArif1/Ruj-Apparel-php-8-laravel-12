<form id="EditForm" method="POST"
    action="{{ route('sampletext.update', $sampletext->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5">Edit Sample Text</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="row">

            <div class="server_side_error"></div>

            {{-- Main Section --}}
            <div class="col-md-12">
                <h5>Main Section</h5>
            </div>

            @foreach (['main_title', 'main_description'] as $field)

                <div class="col-md-12 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <textarea class="form-control tinymceText"
                        name="{{ $field }}" rows="3">{!! $sampletext->$field !!}</textarea>
                </div>

            @endforeach


            {{-- Turnaround Time --}}
            <div class="col-md-12 mt-3">
                <h5>Turnaround Time</h5>
            </div>

            @foreach (['turnaround_time_title', 'turnaround_time_icon', 'turnaround_time_count', 'turnaround_time_description'] as $field)

                <div class="col-md-6 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}" value="{{ $sampletext->$field }}">

                    @if ($field == 'turnaround_time_icon')
                        <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    @endif
                </div>

            @endforeach


            {{-- First Sample --}}
            <div class="col-md-12 mt-3">
                <h5>First Sample</h5>
            </div>

            @foreach (['first_sample_title', 'first_sample_icon', 'first_sample_count', 'first_sample_description'] as $field)

                <div class="col-md-6 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}" value="{{ $sampletext->$field }}">

                    @if ($field == 'first_sample_icon')
                        <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    @endif
                </div>

            @endforeach


            {{-- Fast Turnaround --}}
            <div class="col-md-12 mt-3">
                <h5>Fast Turnaround</h5>
            </div>

            @foreach (['fast_turnaround_title', 'fast_turnaround_icon', 'fast_turnaround_description'] as $field)

                <div class="col-md-6 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}" value="{{ $sampletext->$field }}">

                    @if ($field == 'fast_turnaround_icon')
                        <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    @endif
                </div>

            @endforeach


            {{-- Quality Assured --}}
            <div class="col-md-12 mt-3">
                <h5>Quality Assured</h5>
            </div>

            @foreach (['quality_assured_title', 'quality_assured_icon', 'quality_assured_description'] as $field)

                <div class="col-md-6 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}" value="{{ $sampletext->$field }}">

                    @if ($field == 'quality_assured_icon')
                        <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    @endif
                </div>

            @endforeach


            {{-- Production Ready --}}
            <div class="col-md-12 mt-3">
                <h5>Production Ready</h5>
            </div>

            @foreach (['production_ready_title', 'production_ready_icon', 'production_ready_description'] as $field)

                <div class="col-md-6 mt-2">
                    <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}" value="{{ $sampletext->$field }}">

                    @if ($field == 'production_ready_icon')
                        <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    @endif
                </div>

            @endforeach


            {{-- Sample Process --}}
            <div class="col-md-12 mt-3">
                <h5>Sample Process</h5>
            </div>

            @for ($i = 1; $i <= 5; $i++)

                @php
                    $field = 'sample_procces_' . $i;
                @endphp

                <div class="col-md-6 mt-2">
                    <label>Sample Process {{ $i }}</label>

                    <input type="text" class="form-control"
                        name="{{ $field }}"
                        value="{{ $sampletext->$field }}">
                </div>

            @endfor

        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" id="EditFormSubmitBtn" class="btn btn-sm btn-primary">
            Update
        </button>
    </div>

</form>
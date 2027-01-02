
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('sastainabilitypage.update', $sastainabilitypage->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5">Edit Sastainability Page</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            {{-- Main Section --}}
            <div class="col-12">
                <h5 class="mb-3">Main Section</h5>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Title</label>
                    <textarea class="form-control tinymceText"
                        name="main_title"
                        rows="3">{!! $sastainabilitypage->main_title !!}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Description</label>
                    <textarea class="form-control tinymceText"
                        name="main_description"
                        rows="4">{!! $sastainabilitypage->main_description !!}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Background Image</label>
                    <input type="file"
                        class="form-control"
                        name="background_image"
                        accept="image/*">

                    @if ($sastainabilitypage->background_image)
                        <img src="{{ asset($sastainabilitypage->background_image) }}"
                            width="150"
                            class="mt-2"
                            alt="">
                    @endif
                </div>
            </div>


            {{-- Counting Boxes --}}
            <div class="col-12 mt-4">
                <hr>
                <h5 class="mb-3">Counting Boxes</h5>
            </div>

            @for ($i = 1; $i <= 4; $i++)

                <div class="col-12">
                    <h6>Counting Box {{ $i }}</h6>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Title {{ $i }}</label>
                        <input type="text"
                            class="form-control"
                            name="counting_box_{{ $i }}_title"
                            value="{{ $sastainabilitypage->{'counting_box_'.$i.'_title'} }}"
                            placeholder="Enter Title">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Count {{ $i }}</label>
                        <input type="text"
                            class="form-control"
                            name="counting_box_{{ $i }}_count"
                            value="{{ $sastainabilitypage->{'counting_box_'.$i.'_count'} }}"
                            placeholder="Enter Count">
                    </div>
                </div>

                <div class="col-12">
                    <hr>
                </div>

            @endfor


            {{-- Commitment Section --}}
            <div class="col-12 mt-3">
                <h5 class="mb-3">Commitment Section</h5>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Commitment Title</label>
                    <textarea class="form-control tinymceText"
                        name="commitment_title"
                        rows="3">{!! $sastainabilitypage->commitment_title !!}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Commitment Description</label>
                    <textarea class="form-control tinymceText"
                        name="commitment_description"
                        rows="4">{{ $sastainabilitypage->commitment_description }}</textarea>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Commitment Image</label>
                    <input type="file"
                        class="form-control"
                        name="commitment_image"
                        accept="image/*">

                    @if ($sastainabilitypage->commitment_image)
                        <img src="{{ asset($sastainabilitypage->commitment_image) }}"
                            width="150"
                            class="mt-2"
                            alt="">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Commitment Image Title</label>
                    <input type="text"
                        class="form-control"
                        name="commitment_image_title"
                        value="{{ $sastainabilitypage->commitment_image_title }}"
                        placeholder="Enter Image Title">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Commitment Image Icon</label>
                    <input type="text"
                        class="form-control"
                        name="commitment_image_icon"
                        value="{{ $sastainabilitypage->commitment_image_icon }}"
                        placeholder="Enter Icon Class">

                    <small>
                        <b>Search Icon</b>
                        <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    </small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Commitment Image Description</label>
                    <input type="text"
                        class="form-control"
                        name="commitment_image_description"
                        value="{{ $sastainabilitypage->commitment_image_description }}"
                        placeholder="Enter Image Description">
                </div>
            </div>


            <div class="col-md-6">
                <div class="form-group">
                    <label>Pillas up Title</label>
                    <input type="text"
                        class="form-control"
                        name="counting_box_5_title"
                        value="{{ $sastainabilitypage->counting_box_5_title }}"
                        placeholder="Enter Image Title">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Pillas bottom Title</label>
                    <input type="text"
                        class="form-control"
                        name="counting_box_5_count"
                        value="{{ $sastainabilitypage->counting_box_5_count }}"
                        placeholder="Enter Image Title">
                </div>
            </div>

            {{-- Certifications Section --}}
            <div class="col-12 mt-4">
                <hr>
                <h5 class="mb-3">Certifications Section</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Certifications Up Title</label>
                    <input type="text"
                        class="form-control"
                        name="certifications_up_title"
                        value="{{ $sastainabilitypage->certifications_up_title }}"
                        placeholder="Enter Up Title">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Certifications Bottom Title</label>
                    <input type="text"
                        class="form-control"
                        name="certifications_bottom_title"
                        value="{{ $sastainabilitypage->certifications_bottom_title }}"
                        placeholder="Enter Bottom Title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Certifications Words</label>
                    <textarea class="form-control"
                        name="certifications_word"
                        rows="3"
                        placeholder="Enter multiple words">{{ $sastainabilitypage->certifications_word }}</textarea>

                    <small class="text-muted">
                        Separate multiple words with commas or new lines.
                    </small>
                </div>
            </div>


            {{-- Partner Section --}}
            <div class="col-12 mt-4">
                <hr>
                <h5 class="mb-3">Partner Section</h5>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Partner Up Title</label>
                    <input type="text"
                        class="form-control"
                        name="partner_up_title"
                        value="{{ $sastainabilitypage->partner_up_title }}"
                        placeholder="Enter Partner Up Title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Partner Bottom Title</label>
                    <textarea class="form-control tinymceText"
                        name="partner_bottom_title"
                        rows="3">{!! $sastainabilitypage->partner_bottom_title !!}</textarea>
                </div>
            </div>

        </div>

    </div>

    <div class="modal-footer">
        <button type="submit"
            id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">
            Update
        </button>
    </div>

</form>

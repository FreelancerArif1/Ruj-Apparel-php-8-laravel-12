
<form id="EditForm" method="POST"
    action="{{ route('partnertext.update', $partnertext->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5">Edit Partner Text</h1>
        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Main Section -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Title</label>
                    <textarea class="form-control tinymceText"
                        name="main_title"
                        rows="3">{{ $partnertext->main_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Description</label>
                    <input type="text" class="form-control"
                        name="main_description"
                        value="{{ $partnertext->main_description }}">
                </div>
            </div>

            <!-- Box 1 -->
            <div class="col-12 mt-3">
                <h5>Box 1</h5>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 1 Title</label>
                    <input type="text" class="form-control"
                        name="box_1_title"
                        value="{{ $partnertext->box_1_title }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 1 Icon</label>
                    <input type="text" class="form-control"
                        name="box_1_icon"
                        value="{{ $partnertext->box_1_icon }}">
                    <small>
                        <b>Search Icon</b>
                        <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 1 Description</label>
                    <input type="text" class="form-control"
                        name="box_1_description"
                        value="{{ $partnertext->box_1_description }}">
                </div>
            </div>

            <!-- Box 2 -->
            <div class="col-12 mt-3">
                <h5>Box 2</h5>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 2 Title</label>
                    <input type="text" class="form-control"
                        name="box_2_title"
                        value="{{ $partnertext->box_2_title }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 2 Icon</label>
                    <input type="text" class="form-control"
                        name="box_2_icon"
                        value="{{ $partnertext->box_2_icon }}">
                    <small>
                        <b>Search Icon</b>
                        <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 2 Description</label>
                    <input type="text" class="form-control"
                        name="box_2_description"
                        value="{{ $partnertext->box_2_description }}">
                </div>
            </div>

            <!-- Box 3 -->
            <div class="col-12 mt-3">
                <h5>Box 3</h5>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 3 Title</label>
                    <input type="text" class="form-control"
                        name="box_3_title"
                        value="{{ $partnertext->box_3_title }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 3 Icon</label>
                    <input type="text" class="form-control"
                        name="box_3_icon"
                        value="{{ $partnertext->box_3_icon }}">
                    <small>
                        <b>Search Icon</b>
                        <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Box 3 Description</label>
                    <input type="text" class="form-control"
                        name="box_3_description"
                        value="{{ $partnertext->box_3_description }}">
                </div>
            </div>

            <!-- Left Bottom -->
            <div class="col-12 mt-3">
                <h5>Left Bottom</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Left Bottom Title</label>
                    <input type="text" class="form-control"
                        name="left_bottom_title"
                        value="{{ $partnertext->left_bottom_title }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Left Bottom Description</label>
                    <input type="text" class="form-control"
                        name="left_bottom_description"
                        value="{{ $partnertext->left_bottom_description }}">
                </div>
            </div>

            <!-- Right Bottom -->
            <div class="col-12 mt-3">
                <h5>Right Bottom</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Right Bottom Title</label>
                    <input type="text" class="form-control"
                        name="right_bottom_title"
                        value="{{ $partnertext->right_bottom_title }}">
                </div>
            </div>

            <!-- <div class="col-md-6">
                <div class="form-group">
                    <label>Right Bottom Description</label>
                    <input type="text" class="form-control"
                        name="right_bottom_description"
                        value="{{ $partnertext->right_bottom_description }}">
                </div>
            </div> -->

            <!-- Certifications -->
            <!-- <div class="col-md-12 mt-3">
                <div class="form-group">
                    <label>Certifications Word</label>
                    <textarea class="form-control"
                        name="certifications_word"
                        rows="3">{{ $partnertext->certifications_word }}</textarea>
                    <small class="text-muted">
                        Separate multiple words using commas, semicolons or new lines.
                    </small>
                </div>
            </div> -->

            <!-- Serial -->
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label>Serial</label>
                    <input type="text" class="form-control"
                        name="serial"
                        value="{{ $partnertext->serial }}">
                </div>
            </div>

            <!-- Status -->
            <div class="col-md-6 mt-3">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1"
                            {{ $partnertext->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $partnertext->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>
            </div>

        </div>

    </div>

    <div class="modal-footer">
        <button type="submit" id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">
            Update
        </button>
    </div>

</form>

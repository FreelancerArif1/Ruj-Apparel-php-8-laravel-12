
<form id="EditForm" method="POST" action="{{ route('gallerytext.update', $gallerytext->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Gallery Text</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="row">

            <div class="server_side_error"></div>

            {{-- Main Section --}}
            <div class="col-md-12">
                <h5>Main Information</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Title</label>
                    <textarea class="form-control tinymceText" name="main_title" placeholder="Enter Main Title" rows="3">{{ $gallerytext->main_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Main Description</label>
                    <textarea class="form-control tinymceText" name="main_description" placeholder="Enter Main Description" rows="4">{!! $gallerytext->main_description !!}</textarea>
                </div>
            </div>


            {{-- Global Presence --}}
            <div class="col-md-12 mt-3">
                <h5>Global Presence</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Global Presence Tile</label>
                    <input type="text" class="form-control" name="globalpresence_tile" value="{{ $gallerytext->globalpresence_tile }}" placeholder="Enter Global Presence Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Global Presence Icon</label>
                    <input type="text" class="form-control" name="globalpresence_icon" value="{{ $gallerytext->globalpresence_icon }}" placeholder="Enter Global Presence Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Global Presence Description</label>
                    <input type="text" class="form-control" name="globalpresence_description" value="{{ $gallerytext->globalpresence_description }}" placeholder="Enter Global Presence Description">
                </div>
            </div>


            {{-- People First --}}
            <div class="col-md-12 mt-3">
                <h5>People First</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>People First Tile</label>
                    <input type="text" class="form-control" name="peoplefirst_tile" value="{{ $gallerytext->peoplefirst_tile }}" placeholder="Enter People First Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>People First Icon</label>
                    <input type="text" class="form-control" name="peoplefirst_icon" value="{{ $gallerytext->peoplefirst_icon }}" placeholder="Enter People First Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>People First Description</label>
                    <input type="text" class="form-control" name="peoplefirst_description" value="{{ $gallerytext->peoplefirst_description }}" placeholder="Enter People First Description">
                </div>
            </div>


            {{-- Inspired Spaces --}}
            <div class="col-md-12 mt-3">
                <h5>Inspired Spaces</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Inspired Spaces Tile</label>
                    <input type="text" class="form-control" name="inspiredspaces_tile" value="{{ $gallerytext->inspiredspaces_tile }}" placeholder="Enter Inspired Spaces Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Inspired Spaces Icon</label>
                    <input type="text" class="form-control" name="inspiredspaces_icon" value="{{ $gallerytext->inspiredspaces_icon }}" placeholder="Enter Inspired Spaces Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Inspired Spaces Description</label>
                    <input type="text" class="form-control" name="inspiredspaces_description" value="{{ $gallerytext->inspiredspaces_description }}" placeholder="Enter Inspired Spaces Description">
                </div>
            </div>


            {{-- Global Offices --}}
            <div class="col-md-12 mt-3">
                <h5>Global Offices</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Global Offices Tile</label>
                    <input type="text" class="form-control" name="globaloffices_tile" value="{{ $gallerytext->globaloffices_tile }}" placeholder="Enter Global Offices Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Global Offices Icon</label>
                    <input type="text" class="form-control" name="globaloffices_icon" value="{{ $gallerytext->globaloffices_icon }}" placeholder="Enter Global Offices Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Global Offices Description</label>
                    <input type="text" class="form-control" name="globaloffices_description" value="{{ $gallerytext->globaloffices_description }}" placeholder="Enter Global Offices Description">
                </div>
            </div>


            {{-- Team Members --}}
            <div class="col-md-12 mt-3">
                <h5>Team Members</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Members Tile</label>
                    <input type="text" class="form-control" name="teammembers_tile" value="{{ $gallerytext->teammembers_tile }}" placeholder="Enter Team Members Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Members Icon</label>
                    <input type="text" class="form-control" name="teammembers_icon" value="{{ $gallerytext->teammembers_icon }}" placeholder="Enter Team Members Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Team Members Description</label>
                    <input type="text" class="form-control" name="teammembers_description" value="{{ $gallerytext->teammembers_description }}" placeholder="Enter Team Members Description">
                </div>
            </div>


            {{-- Showrooms --}}
            <div class="col-md-12 mt-3">
                <h5>Showrooms & Labs</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Showrooms Tile</label>
                    <input type="text" class="form-control" name="showrooms_tile" value="{{ $gallerytext->showrooms_tile }}" placeholder="Enter Showrooms Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Showrooms Icon</label>
                    <input type="text" class="form-control" name="showrooms_icon" value="{{ $gallerytext->showrooms_icon }}" placeholder="Enter Showrooms Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Showrooms Description</label>
                    <input type="text" class="form-control" name="showrooms_description" value="{{ $gallerytext->showrooms_description }}" placeholder="Enter Showrooms Description">
                </div>
            </div>


            {{-- Purpose --}}
            <div class="col-md-12 mt-3">
                <h5>Purpose</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Purpose Tile</label>
                    <input type="text" class="form-control" name="purpose_tile" value="{{ $gallerytext->purpose_tile }}" placeholder="Enter Purpose Tile">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Purpose Icon</label>
                    <input type="text" class="form-control" name="purpose_icon" value="{{ $gallerytext->purpose_icon }}" placeholder="Enter Purpose Icon">
                    <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Purpose Description</label>
                    <input type="text" class="form-control" name="purpose_description" value="{{ $gallerytext->purpose_description }}" placeholder="Enter Purpose Description">
                </div>
            </div>


            {{-- Common Information --}}
            <div class="col-md-12 mt-3">
                <h5>Common Information</h5>
                <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Serial</label>
                    <input type="number" class="form-control" name="serial" value="{{ $gallerytext->serial }}" placeholder="Enter Serial" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $gallerytext->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $gallerytext->status == 2 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" id="EditFormSubmitBtn" class="btn btn-sm btn-primary">
            Update
        </button>
    </div>

</form>

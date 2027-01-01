
<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="CreateForm" action="{{ route('gallerytext.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add New Gallery Text</h1>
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
                                <textarea class="form-control tinymceText" name="main_title" placeholder="Enter Main Title" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Description</label>
                                <textarea class="form-control tinymceText" name="main_description" placeholder="Enter Main Description" rows="4"></textarea>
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
                                <input type="text" class="form-control" name="globalpresence_tile" placeholder="Enter Global Presence Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Global Presence Icon</label>
                                <input type="text" class="form-control" name="globalpresence_icon" placeholder="Enter Global Presence Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Global Presence Description</label>
                                <input type="text" class="form-control" name="globalpresence_description" placeholder="Enter Global Presence Description">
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
                                <input type="text" class="form-control" name="peoplefirst_tile" placeholder="Enter People First Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>People First Icon</label>
                                <input type="text" class="form-control" name="peoplefirst_icon" placeholder="Enter People First Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>People First Description</label>
                                <input type="text" class="form-control" name="peoplefirst_description" placeholder="Enter People First Description">
                            </div>
                        </div>


                        {{-- Inspi#f69520 Spaces --}}
                        <div class="col-md-12 mt-3">
                            <h5>Inspi#f69520 Spaces</h5>
                            <hr style="border: 0; border-top: 1px solid #f69520; opacity: 1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Inspi#f69520 Spaces Tile</label>
                                <input type="text" class="form-control" name="inspi#f69520spaces_tile" placeholder="Enter Inspi#f69520 Spaces Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Inspi#f69520 Spaces Icon</label>
                                <input type="text" class="form-control" name="inspi#f69520spaces_icon" placeholder="Enter Inspi#f69520 Spaces Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Inspi#f69520 Spaces Description</label>
                                <input type="text" class="form-control" name="inspi#f69520spaces_description" placeholder="Enter Inspi#f69520 Spaces Description">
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
                                <input type="text" class="form-control" name="globaloffices_tile" placeholder="Enter Global Offices Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Global Offices Icon</label>
                                <input type="text" class="form-control" name="globaloffices_icon" placeholder="Enter Global Offices Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Global Offices Description</label>
                                <input type="text" class="form-control" name="globaloffices_description" placeholder="Enter Global Offices Description">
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
                                <input type="text" class="form-control" name="teammembers_tile" placeholder="Enter Team Members Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Team Members Icon</label>
                                <input type="text" class="form-control" name="teammembers_icon" placeholder="Enter Team Members Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Team Members Description</label>
                                <input type="text" class="form-control" name="teammembers_description" placeholder="Enter Team Members Description">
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
                                <input type="text" class="form-control" name="showrooms_tile" placeholder="Enter Showrooms Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Showrooms Icon</label>
                                <input type="text" class="form-control" name="showrooms_icon" placeholder="Enter Showrooms Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Showrooms Description</label>
                                <input type="text" class="form-control" name="showrooms_description" placeholder="Enter Showrooms Description">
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
                                <input type="text" class="form-control" name="purpose_tile" placeholder="Enter Purpose Tile">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Purpose Icon</label>
                                <input type="text" class="form-control" name="purpose_icon" placeholder="Enter Purpose Icon">
                                <b>Search Icon</b> <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Purpose Description</label>
                                <input type="text" class="form-control" name="purpose_description" placeholder="Enter Purpose Description">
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
                                <input type="number" class="form-control" name="serial" placeholder="Enter Serial" requi#f69520>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="2">Inactive</option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" id="CreateModalSubmitBtn" class="btn btn-sm btn-primary">
                        Submit
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>


{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        </div>
    </div>
</div>

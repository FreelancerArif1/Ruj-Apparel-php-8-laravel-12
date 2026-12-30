<!-- Create Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('sampleimage.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Sample Image
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <label>Sample Development</label>

                            <select name="sampledevelopment_id" class="form-control">
                                <option value="">Select Sample Development</option>

                                @foreach ($sampledevelopments as $sampledevelopment)
                                    <option value="{{ $sampledevelopment->id }}">
                                        {{ $sampledevelopment->title }}
                                    </option>
                                @endforeach

                            </select>

                        </div>
                    </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Image</label>

                                <input type="file"
                                    class="form-control"
                                    name="image"
                                    accept="image/*">

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Serial</label>

                                <input type="text"
                                    class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial">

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

                    <button type="submit"
                        id="CreateModalSubmitBtn"
                        class="btn btn-sm btn-primary">
                        Submit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Edit Modal -->

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>
<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm" action="{{ route('satisfaction.store') }}" method="POST">

                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add New Satisfaction</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label>Title</label>

                                <textarea class="form-control tinymceText"
                                    name="title"
                                    rows="3"
                                    placeholder="Enter Title"></textarea>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label>Description</label>

                                <textarea class="form-control tinymceText"
                                    name="description"
                                    rows="4"
                                    placeholder="Enter Description"></textarea>
                            </div>
                        </div>

                        <!-- On Time Delivery -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>On Time Delivery Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="on_time_delevery_title"
                                    placeholder="Enter On Time Delivery Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>On Time Delivery Count</label>

                                <input type="text"
                                    class="form-control"
                                    name="on_time_delevery_count"
                                    placeholder="Enter On Time Delivery Count">
                            </div>
                        </div>

                        <!-- Quality Acceptance -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Quality Acceptance Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="quality_acceptance_title"
                                    placeholder="Enter Quality Acceptance Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Quality Acceptance Count</label>

                                <input type="text"
                                    class="form-control"
                                    name="quality_acceptance_count"
                                    placeholder="Enter Quality Acceptance Count">
                            </div>
                        </div>

                        <!-- Happy Partner -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Happy Partner Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="happy_partner_title"
                                    placeholder="Enter Happy Partner Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Happy Partner Count</label>

                                <input type="text"
                                    class="form-control"
                                    name="happy_partner_count"
                                    placeholder="Enter Happy Partner Count">
                            </div>
                        </div>

                        <!-- Delivered -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Delivered Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="delivered_title"
                                    placeholder="Enter Delivered Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Delivered Count</label>

                                <input type="text"
                                    class="form-control"
                                    name="delivered_count"
                                    placeholder="Enter Delivered Count">
                            </div>
                        </div>

                        <!-- Serial -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Serial</label>

                                <input type="text"
                                    class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial">
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Status</label>

                                <select name="status" class="form-control">
                                    <option value="1" selected>Active</option>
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
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>

{{-- Create Modal --}}
<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('producttext.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add New Product Text</h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-12">
                            <div class="server_side_error"></div>
                        </div>

                        {{-- Home Page Title --}}
                        <div class="col-md-12">
                            <label class="form-label">Home Page Title</label>
                            <textarea name="home_page_title"
                                class="form-control tinymceText"
                                rows="2"
                                placeholder="Enter Home Page Title"></textarea>
                        </div>

                        {{-- Home Page Description --}}
                        <div class="col-md-12">
                            <label class="form-label">Home Page Description</label>
                            <textarea name="home_page_description"
                                class="form-control tinymceText"
                                rows="3"
                                placeholder="Enter Home Page Description"></textarea>
                        </div>

                        {{-- Product Page Title --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Page Title</label>
                            <textarea name="product_page_title"
                                class="form-control tinymceText"
                                rows="2"
                                placeholder="Enter Product Page Title"></textarea>
                        </div>

                        {{-- Product Page Description --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Page Description</label>
                            <textarea name="product_page_description"
                                class="form-control tinymceText"
                                rows="3"
                                placeholder="Enter Product Page Description"></textarea>
                        </div>

                        {{-- Product Page Image --}}
                        <div class="col-md-6">
                            <label class="form-label">Product Page Image</label>
                            <input type="file"
                                name="product_page_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp">
                        </div>

                        {{-- Product Page Product Title --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Page Product Title</label>
                            <textarea name="product_page_product_title"
                                class="form-control tinymceText"
                                rows="2"
                                placeholder="Enter Product Title"></textarea>
                        </div>

                        {{-- Looking For Title --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Page Looking For Title</label>
                            <textarea name="product_page_loocking_for_title"
                                class="form-control tinymceText"
                                rows="2"
                                placeholder="Enter Looking For Title"></textarea>
                        </div>

                        {{-- Looking For Description --}}
                        <div class="col-md-12">
                            <label class="form-label">Product Page Looking For Description</label>
                            <textarea name="product_page_loocking_for_description"
                                class="form-control tinymceText"
                                rows="3"
                                placeholder="Enter Looking For Description"></textarea>
                        </div>

                        {{-- Add Info 1 --}}
                        <!-- <div class="col-md-12">
                            <label class="form-label">Add Info 1</label>
                            <textarea name="add_info_1"
                                class="form-control tinymceText"
                                rows="3"
                                placeholder="Enter Add Info 1"></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Add Info 2</label>
                            <textarea name="add_info_2"
                                class="form-control tinymceText"
                                rows="3"
                                placeholder="Enter Add Info 2"></textarea>
                        </div> -->

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-sm btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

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


{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>

</div>

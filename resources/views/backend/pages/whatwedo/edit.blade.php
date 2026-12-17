
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('whatwedo.update', $whatwedo->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit What We Do
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Main Title -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Title</label>

                    <textarea
                        class="form-control tinymceText"
                        name="title"
                        placeholder="Enter Title"
                        rows="3">{{ $whatwedo->title }}</textarea>
                </div>
            </div>

            <!-- Main Description -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        placeholder="Enter Description"
                        rows="4">{{ $whatwedo->description }}</textarea>
                </div>
            </div>

            <hr class="my-3">

            <!-- Image 1 -->
            <div class="col-md-12">
                <h5>Image 1 Details</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 1</label>

                    <input type="file"
                        class="form-control"
                        name="image_1"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($whatwedo->image_1)
                        <img src="{{ asset($whatwedo->image_1) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 1">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 1 Title</label>

                    <textarea
                        class="form-control"
                        name="image_1_title"
                        rows="2"
                        placeholder="Enter Image 1 Title">{{ $whatwedo->image_1_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Image 1 Slogan</label>

                    <textarea
                        class="form-control"
                        name="image_1_slogan"
                        rows="2"
                        placeholder="Enter Image 1 Slogan">{{ $whatwedo->image_1_slogan }}</textarea>
                </div>
            </div>

            <hr class="my-3">

            <!-- Image 2 -->
            <div class="col-md-12">
                <h5>Image 2 Details</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 2</label>

                    <input type="file"
                        class="form-control"
                        name="image_2"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($whatwedo->image_2)
                        <img src="{{ asset($whatwedo->image_2) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 2">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 2 Title</label>

                    <textarea
                        class="form-control"
                        name="image_2_title"
                        rows="2"
                        placeholder="Enter Image 2 Title">{{ $whatwedo->image_2_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Image 2 Slogan</label>

                    <textarea
                        class="form-control"
                        name="image_2_slogan"
                        rows="2"
                        placeholder="Enter Image 2 Slogan">{{ $whatwedo->image_2_slogan }}</textarea>
                </div>
            </div>

            <hr class="my-3">

            <!-- Image 3 -->
            <div class="col-md-12">
                <h5>Image 3 Details</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 3</label>

                    <input type="file"
                        class="form-control"
                        name="image_3"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($whatwedo->image_3)
                        <img src="{{ asset($whatwedo->image_3) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 3">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 3 Title</label>

                    <textarea
                        class="form-control"
                        name="image_3_title"
                        rows="2"
                        placeholder="Enter Image 3 Title">{{ $whatwedo->image_3_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Image 3 Slogan</label>

                    <textarea
                        class="form-control"
                        name="image_3_slogan"
                        rows="2"
                        placeholder="Enter Image 3 Slogan">{{ $whatwedo->image_3_slogan }}</textarea>
                </div>
            </div>

            <hr class="my-3">

            <!-- Image 4 -->
            <div class="col-md-12">
                <h5>Image 4 Details</h5>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 4</label>

                    <input type="file"
                        class="form-control"
                        name="image_4"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($whatwedo->image_4)
                        <img src="{{ asset($whatwedo->image_4) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 4">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image 4 Title</label>

                    <textarea
                        class="form-control"
                        name="image_4_title"
                        rows="2"
                        placeholder="Enter Image 4 Title">{{ $whatwedo->image_4_title }}</textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Image 4 Slogan</label>

                    <textarea
                        class="form-control"
                        name="image_4_slogan"
                        rows="2"
                        placeholder="Enter Image 4 Slogan">{{ $whatwedo->image_4_slogan }}</textarea>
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

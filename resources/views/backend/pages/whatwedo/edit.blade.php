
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

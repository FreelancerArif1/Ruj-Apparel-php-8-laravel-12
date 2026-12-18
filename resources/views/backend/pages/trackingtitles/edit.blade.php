<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('trackingtitle.update', $trackingtitle->id) }}">

    @csrf

    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Tracking Title
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Title -->

            <div class="col-md-12">

                <div class="form-group">

                    <label>Title</label>

                    <textarea
                        class="form-control tinymceText"
                        name="title"
                        placeholder="Enter Title"
                        rows="3">{{ $trackingtitle->title }}</textarea>

                </div>

            </div>

            <!-- Description -->

            <div class="col-md-12">

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        placeholder="Enter Description"
                        rows="5">{{ $trackingtitle->description }}</textarea>

                </div>

            </div>

            <!-- Image 1 -->

            <div class="col-md-4">

                <div class="form-group">

                    <label>Image 1</label>

                    <input type="file"
                        class="form-control"
                        name="image_1"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($trackingtitle->image_1)
                        <img src="{{ asset($trackingtitle->image_1) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 1">
                    @endif

                </div>

            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 1 Title</label>
                    <input type="text"
                        class="form-control"
                        name="image_1_title"
                        value="{{ $trackingtitle->image_1_title }}"
                        placeholder="Enter Image 1 Title">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 1 Description</label>
                    <textarea
                        class="form-control"
                        name="image_1_descripton"
                        rows="3"
                        placeholder="Enter Image 1 Description">{{ $trackingtitle->image_1_descripton }}</textarea>
                </div>
            </div>


            <!-- Image 2 -->

            <div class="col-md-4">

                <div class="form-group">

                    <label>Image 2</label>

                    <input type="file"
                        class="form-control"
                        name="image_2"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($trackingtitle->image_2)
                        <img src="{{ asset($trackingtitle->image_2) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 2">
                    @endif

                </div>

            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 2 Title</label>
                    <input type="text"
                        class="form-control"
                        name="image_2_title"
                        value="{{ $trackingtitle->image_2_title }}"
                        placeholder="Enter Image 2 Title">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 2 Description</label>
                    <textarea
                        class="form-control"
                        name="image_2_descripton"
                        rows="3"
                        placeholder="Enter Image 2 Description">{{ $trackingtitle->image_2_descripton }}</textarea>
                </div>
            </div>

            <!-- Image 3 -->

            <div class="col-md-4">

                <div class="form-group">

                    <label>Image 3</label>

                    <input type="file"
                        class="form-control"
                        name="image_3"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($trackingtitle->image_3)
                        <img src="{{ asset($trackingtitle->image_3) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 3">
                    @endif

                </div>

            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 3 Title</label>
                    <input type="text"
                        class="form-control"
                        name="image_3_title"
                        value="{{ $trackingtitle->image_3_title }}"
                        placeholder="Enter Image 3 Title">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 3 Description</label>
                    <textarea
                        class="form-control"
                        name="image_3_descripton"
                        rows="3"
                        placeholder="Enter Image 3 Description">{{ $trackingtitle->image_3_descripton }}</textarea>
                </div>
            </div>


            <!-- Image 4 -->

            <div class="col-md-4">

                <div class="form-group">

                    <label>Image 4</label>

                    <input type="file"
                        class="form-control"
                        name="image_4"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($trackingtitle->image_4)
                        <img src="{{ asset($trackingtitle->image_4) }}"
                            width="120"
                            class="mt-2"
                            alt="Image 4">
                    @endif

                </div>

            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 4 Title</label>
                    <input type="text"
                        class="form-control"
                        name="image_4_title"
                        value="{{ $trackingtitle->image_4_title }}"
                        placeholder="Enter Image 4 Title">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label>Image 4 Description</label>
                    <textarea
                        class="form-control"
                        name="image_4_descripton"
                        rows="3"
                        placeholder="Enter Image 4 Description">{{ $trackingtitle->image_4_descripton }}</textarea>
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
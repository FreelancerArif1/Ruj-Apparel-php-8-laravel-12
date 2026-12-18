<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('servietitles.update', $servietitle->id) }}">

    @csrf

    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Service Title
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
                        rows="3">{{ $servietitle->title }}</textarea>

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
                        rows="5">{{ $servietitle->description }}</textarea>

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
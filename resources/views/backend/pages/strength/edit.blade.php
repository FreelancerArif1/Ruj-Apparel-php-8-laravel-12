
<form id="EditForm"
    method="POST"
    action="{{ route('strength.update', $strength->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Strength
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
                        rows="3"
                        placeholder="Enter Title">{!! $strength->title !!}</textarea>

                </div>

            </div>

            <!-- Description -->

            <div class="col-md-12">

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        rows="3"
                        placeholder="Enter Description">{!! $strength->description !!}</textarea>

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


<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('giants.update', $giants->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Giants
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

                    <input type="text"
                        class="form-control"
                        name="title"
                        value="{{ $giants->title }}"
                        placeholder="Enter Title">

                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">

                    <label>Link</label>

                    <input type="text"
                        class="form-control"
                        name="link"
                        value="{{ $giants->link }}"
                        placeholder="Enter Link">

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($giants->image)
                        <img src="{{ asset($giants->image) }}"
                            width="120"
                            class="mt-2"
                            alt="{{ $giants->title }}">
                    @endif

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $giants->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $giants->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $giants->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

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

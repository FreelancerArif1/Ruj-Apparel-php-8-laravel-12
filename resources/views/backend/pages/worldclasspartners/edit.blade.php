
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('worldclasspartners.update', $worldclasspartners->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit World Class Partner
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
                        value="{{ $worldclasspartners->title }}"
                        placeholder="Enter Title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Link</label>
                    <textarea class="form-control"
                        name="link"
                        rows="3"
                        placeholder="Enter Link">{{ $worldclasspartners->link }}</textarea>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Image</label>
                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/*">

                    @if ($worldclasspartners->image)
                        <img src="{{ asset($worldclasspartners->image) }}"
                            width="120"
                            class="mt-2"
                            alt="World Class Partner Image">
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Serial</label>
                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $worldclasspartners->serial }}"
                        placeholder="Enter Serial">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $worldclasspartners->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $worldclasspartners->status == 2 ? 'selected' : '' }}>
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

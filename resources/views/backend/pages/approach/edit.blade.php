
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('approach.update', $approach->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Approach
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
                        rows="3">{{ $approach->title }}</textarea>

                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        placeholder="Enter Description"
                        rows="4">{{ $approach->description }}</textarea>

                </div>
            </div>
<!-- 
            <div class="col-md-6">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($approach->image)

                        <img src="{{ asset($approach->image) }}"
                            width="120"
                            class="mt-2"
                            alt="Approach Image">

                    @endif

                </div>
            </div> -->

            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $approach->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $approach->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $approach->status == 2 ? 'selected' : '' }}>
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

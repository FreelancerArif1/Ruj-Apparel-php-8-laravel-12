
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('aboutcount.update', $aboutcount->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit About Count
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text"
                        class="form-control"
                        name="title"
                        value="{{ $aboutcount->title }}"
                        placeholder="Enter Title">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Count</label>
                    <input type="text"
                        class="form-control"
                        name="count"
                        value="{{ $aboutcount->count }}"
                        placeholder="Enter Count">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>suffix</label>
                    <input type="text" value="{{ $aboutcount->suffix }}"
                        class="form-control"
                        name="suffix"
                    >
                </div>
            </div>

            <!-- <div class="col-md-6">
                <div class="form-group">
                    <label>Image</label>
                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/*">

                    @if ($aboutcount->image)
                        <img src="{{ asset($aboutcount->image) }}"
                            width="120"
                            class="mt-2"
                            alt="About Count Image">
                    @endif
                </div>
            </div> -->

            <div class="col-md-6">
                <div class="form-group">
                    <label>Serial</label>
                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $aboutcount->serial }}"
                        placeholder="Enter Serial">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $aboutcount->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $aboutcount->status == 2 ? 'selected' : '' }}>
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

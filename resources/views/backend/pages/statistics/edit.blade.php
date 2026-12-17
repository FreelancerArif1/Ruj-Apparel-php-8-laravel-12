
<form id="EditForm"
    method="POST"
    action="{{ route('statistics.update', $statistics->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Statistics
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
                        value="{{ $statistics->title }}"
                        placeholder="Enter Title"
                        required>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Counting</label>

                    <input type="text"
                        class="form-control"
                        name="counting"
                        value="{{ $statistics->counting }}"
                        placeholder="Enter Counting"
                        required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $statistics->serial }}"
                        placeholder="Enter Serial"
                        required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Status</label>

                    <select name="status" class="form-control" required>

                        <option value="1"
                            {{ $statistics->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $statistics->status == 2 ? 'selected' : '' }}>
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

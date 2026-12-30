<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('sampleimage.update', $sampleimage->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Sample Image
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>
            <div class="col-md-6">
                <div class="form-group">

                    <label>Sample Development</label>

                    <select name="sampledevelopment_id" class="form-control">

                        <option value="">Select Sample Development</option>

                        @foreach ($sampledevelopments as $sampledevelopment)
                            <option value="{{ $sampledevelopment->id }}"
                                {{ $sampleimage->sampledevelopment_id == $sampledevelopment->id ? 'selected' : '' }}>
                                {{ $sampledevelopment->title }}
                            </option>
                        @endforeach

                    </select>

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/*">

                    @if ($sampleimage->image)
                        <img src="{{ asset($sampleimage->image) }}"
                            width="120"
                            class="mt-2"
                            alt="Sample Image">
                    @endif

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $sampleimage->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $sampleimage->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $sampleimage->status == 2 ? 'selected' : '' }}>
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
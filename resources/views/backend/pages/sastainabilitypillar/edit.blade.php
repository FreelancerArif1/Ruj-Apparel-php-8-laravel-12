
<form id="EditForm"
    method="POST"
    action="{{ route('sastainabilitypillar.update', $sastainabilitypillar->id) }}">

    @csrf
    @method('PUT')


    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Sastainability Pillar
        </h1>

        <button type="button"
            class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>


    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>


            {{-- Title --}}

            <div class="col-md-12">
                <div class="form-group">

                    <label>Title</label>

                    <input type="text"
                        class="form-control"
                        name="title"
                        value="{{ $sastainabilitypillar->title }}"
                        placeholder="Enter Title">

                </div>
            </div>


            {{-- Icon --}}

            <div class="col-md-12">
                <div class="form-group">

                    <label>Icon</label>

                    <input type="text"
                        class="form-control"
                        name="icon"
                        value="{{ $sastainabilitypillar->icon }}"
                        placeholder="Enter Icon Class">

                    <small>
                        <b>Search Icon</b>
                        <a target="_blank"
                            href="https://fontawesome.com/v4/icons/">
                            Here
                        </a>
                    </small>

                </div>
            </div>


            {{-- First Description --}}

            <div class="col-md-12">
                <div class="form-group">

                    <label>First Description</label>

                    <textarea class="form-control tinymceText"
                        name="first_description"
                        rows="4"
                        placeholder="Enter First Description">{!! $sastainabilitypillar->first_description !!}</textarea>

                </div>
            </div>


            {{-- Second Description --}}

            <div class="col-md-12">
                <div class="form-group">

                    <label>Second Description</label>

                    <textarea class="form-control tinymceText"
                        name="second_description"
                        rows="4"
                        placeholder="Enter Second Description">{!! $sastainabilitypillar->second_description !!}</textarea>

                </div>
            </div>


            {{-- Serial --}}

            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $sastainabilitypillar->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>


            {{-- Status --}}

            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $sastainabilitypillar->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $sastainabilitypillar->status == 2 ? 'selected' : '' }}>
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

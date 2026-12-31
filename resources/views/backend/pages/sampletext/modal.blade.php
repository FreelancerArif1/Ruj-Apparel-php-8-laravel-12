<!-- Create Modal -->
<style>
    h5{
        color: #f69520;
        font-style: italic;
        border-bottom: 1px solid;
    }
</style>
<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('sampletext.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5">
                        Add Sample Text
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        {{-- Main Section --}}

                        <div class="col-md-12">
                            <h5 class="mb-3">Main Section</h5>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Title</label>
                                <textarea class="form-control tinymceText"
                                    name="main_title" rows="3"
                                    placeholder="Enter Main Title"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Description</label>
                                <textarea class="form-control tinymceText"
                                    name="main_description" rows="3"
                                    placeholder="Enter Main Description"></textarea>
                            </div>
                        </div>


                        {{-- Turnaround Time --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">Turnaround Time</h5>
                        </div>

                        <div class="col-md-6">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                name="turnaround_time_title"
                                placeholder="Enter Title">
                        </div>

                        <div class="col-md-6">
                            <label>Icon</label>
                            <input type="text" class="form-control"
                                name="turnaround_time_icon"
                                placeholder="Enter Icon">
                        </div>

                        <div class="col-md-6">
                            <label>Count</label>
                            <input type="text" class="form-control"
                                name="turnaround_time_count"
                                placeholder="Enter Count">
                        </div>

                        <div class="col-md-6">
                            <label>Description</label>
                            <input type="text" class="form-control"
                                name="turnaround_time_description"
                                placeholder="Enter Description">
                        </div>


                        {{-- First Sample --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">First Sample</h5>
                        </div>

                        <div class="col-md-6">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                name="first_sample_title"
                                placeholder="Enter Title">
                        </div>

                        <div class="col-md-6">
                            <label>Icon</label>
                            <input type="text" class="form-control"
                                name="first_sample_icon"
                                placeholder="Enter Icon">
                        </div>

                        <div class="col-md-6">
                            <label>Count</label>
                            <input type="text" class="form-control"
                                name="first_sample_count"
                                placeholder="Enter Count">
                        </div>

                        <div class="col-md-6">
                            <label>Description</label>
                            <input type="text" class="form-control"
                                name="first_sample_description"
                                placeholder="Enter Description">
                        </div>


                        {{-- Fast Turnaround --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">Fast Turnaround</h5>
                        </div>

                        <div class="col-md-6">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                name="fast_turnaround_title"
                                placeholder="Enter Title">
                        </div>

                        <div class="col-md-6">
                            <label>Icon</label>
                            <input type="text" class="form-control"
                                name="fast_turnaround_icon"
                                placeholder="Enter Icon">
                        </div>

                        <div class="col-md-12">
                            <label>Description</label>
                            <textarea class="form-control tinymceText"
                                name="fast_turnaround_description"
                                rows="3"></textarea>
                        </div>


                        {{-- Quality Assured --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">Quality Assured</h5>
                        </div>

                        <div class="col-md-6">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                name="quality_assured_title"
                                placeholder="Enter Title">
                        </div>

                        <div class="col-md-6">
                            <label>Icon</label>
                            <input type="text" class="form-control"
                                name="quality_assured_icon"
                                placeholder="Enter Icon">
                        </div>

                        <div class="col-md-12">
                            <label>Description</label>
                            <textarea class="form-control tinymceText"
                                name="quality_assured_description"
                                rows="3"></textarea>
                        </div>


                        {{-- Production Ready --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">Production Ready</h5>
                        </div>

                        <div class="col-md-6">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                name="production_ready_title"
                                placeholder="Enter Title">
                        </div>

                        <div class="col-md-6">
                            <label>Icon</label>
                            <input type="text" class="form-control"
                                name="production_ready_icon"
                                placeholder="Enter Icon">
                        </div>

                        <div class="col-md-12">
                            <label>Description</label>
                            <textarea class="form-control tinymceText"
                                name="production_ready_description"
                                rows="3"></textarea>
                        </div>


                        {{-- Sample Process --}}

                        <div class="col-md-12 mt-3">
                            <h5 class="mb-3">Sample Process</h5>
                        </div>

                        @for ($i = 1; $i <= 5; $i++)

                            <div class="col-md-6">
                                <div class="form-group">

                                    <label>Sample Process {{ $i }}</label>

                                    <input type="text"
                                        class="form-control"
                                        name="sample_procces_{{ $i }}"
                                        placeholder="Enter Sample Process {{ $i }}">

                                </div>
                            </div>

                        @endfor

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit" id="CreateModalSubmitBtn"
                        class="btn btn-sm btn-primary">
                        Submit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- Edit Modal --}}

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>
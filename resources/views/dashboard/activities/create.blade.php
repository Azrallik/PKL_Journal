
@extends('layouts.dashboard')

@section('content')

<style>
    .activity-page {
        color: #49383E;
    }

    .activity-panel {
        background: #FFFEFC;
        border: 1px solid rgba(232, 196, 206, .55);
        border-radius: 24px;
        box-shadow: 0 12px 35px rgba(185, 130, 145, .08);
    }

    .activity-input {
        width: 100%;
        border: 1px solid #E8C4CE;
        background: #FFFEFC;
        border-radius: 13px;
        padding: 13px 15px;
        color: #49383E;
        font-size: 14px;
        outline: none;
        transition: border-color .25s, box-shadow .25s, background .25s;
    }

    .activity-input:hover {
        border-color: #B98291;
    }

    .activity-input:focus {
        border-color: #B98291;
        box-shadow: 0 0 0 4px rgba(185, 130, 145, .12);
        background: white;
    }

    .activity-input::placeholder {
        color: #B5A3A9;
    }

    .activity-label {
        display: block;
        color: #49383E;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .activity-hint {
        color: #927D84;
        font-size: 12px;
        margin-top: 7px;
    }

    .upload-zone {
        border: 2px dashed #E8C4CE;
        border-radius: 18px;
        background: linear-gradient(145deg, #FFFEFC, #FCEEF1);
        transition: all .25s ease;
        cursor: pointer;
    }

    .upload-zone:hover,
    .upload-zone.dragging {
        border-color: #B98291;
        background: #FCEEF1;
        transform: translateY(-2px);
    }

    .photo-preview {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
        aspect-ratio: 1 / 1;
        background: #FCEEF1;
        border: 1px solid #E8C4CE;
    }

    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-remove {
        position: absolute;
        top: 7px;
        right: 7px;
        width: 29px;
        height: 29px;
        border-radius: 50%;
        background: rgba(73, 56, 62, .78);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        border: none;
        transition: background .2s, transform .2s;
    }

    .photo-remove:hover {
        background: #B98291;
        transform: scale(1.08);
    }

    .submit-button {
        background: linear-gradient(135deg, #B98291, #A86F80);
        color: white;
        border-radius: 13px;
        padding: 13px 24px;
        font-weight: 700;
        font-size: 14px;
        transition: all .25s ease;
        box-shadow: 0 7px 18px rgba(185, 130, 145, .22);
    }

    .submit-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 11px 23px rgba(185, 130, 145, .3);
    }

    .cancel-button {
        border: 1px solid #E8C4CE;
        color: #927D84;
        border-radius: 13px;
        padding: 13px 22px;
        font-weight: 600;
        font-size: 14px;
        transition: all .2s ease;
    }

    .cancel-button:hover {
        background: #FCEEF1;
        color: #49383E;
    }

    .soft-decoration {
        animation: floatDecoration 6s ease-in-out infinite;
    }

    @keyframes floatDecoration {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-9px); }
    }

    @media (max-width: 640px) {
        .activity-panel {
            border-radius: 18px;
        }
    }
</style>

<div class="activity-page space-y-6">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-xs text-[#927D84] mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-[#B98291]">
                    Dashboard
                </a>

                <span>/</span>

                <a href="{{ route('activities.index') }}" class="hover:text-[#B98291]">
                    Activities
                </a>

                <span>/</span>

                <span class="text-[#49383E] font-semibold">
                    Create Activity
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                Create New Activity
                <span class="inline-block soft-decoration">♡</span>
            </h1>

            <p class="text-sm text-[#927D84] mt-2">
                Capture your daily progress and document your internship journey.
            </p>
        </div>

        <a href="{{ route('activities.index') }}"
           class="cancel-button inline-flex items-center justify-center gap-2 bg-white">
            <span>←</span>
            Back to Activities
        </a>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- VALIDATION SUMMARY --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-bold text-sm text-red-700 mb-2">
                Please check the following errors:
            </p>

            <ul class="list-disc pl-5 space-y-1 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- INTRO BANNER --}}
    <div class="relative overflow-hidden rounded-2xl p-6 sm:p-8"
         style="background: linear-gradient(120deg, #F3E3E7 0%, #FCEEF1 55%, #FFFEFC 100%);">

        <div class="absolute -right-8 -top-12 w-44 h-44 rounded-full bg-white/40"></div>
        <div class="absolute right-28 -bottom-16 w-36 h-36 rounded-full bg-[#E8C4CE]/30"></div>

        <div class="relative z-10 max-w-xl">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/70 px-3 py-1.5 text-xs font-semibold text-[#A86F80] mb-3">
                <span>✦</span>
                Your Internship Journal
            </div>

            <h2 class="text-xl sm:text-2xl font-bold text-[#49383E]">
                Every little progress matters.
            </h2>

            <p class="text-sm text-[#927D84] mt-2 leading-relaxed">
                Write down what you learned, what you accomplished,
                and the moments worth remembering during your internship.
            </p>
        </div>

        <div class="absolute right-8 top-1/2 -translate-y-1/2 hidden md:block soft-decoration">
            <div class="w-20 h-20 rounded-3xl bg-white/70 shadow-lg flex items-center justify-center rotate-6">
                <span class="text-4xl">📔</span>
            </div>
        </div>

    </div>


    {{-- MAIN FORM --}}
    <form action="{{ route('activities.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="activityForm">

        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- LEFT: ACTIVITY INFORMATION --}}
            <div class="xl:col-span-2 space-y-6">

                <div class="activity-panel p-5 sm:p-7">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-11 h-11 rounded-xl bg-[#FCEEF1] flex items-center justify-center text-xl">
                            ✎
                        </div>

                        <div>
                            <h2 class="font-bold text-lg">
                                Activity Information
                            </h2>

                            <p class="text-xs text-[#927D84] mt-1">
                                Fill in the details of your daily activity.
                            </p>
                        </div>
                    </div>


                    {{-- TITLE --}}
                    <div class="mb-6">
                        <label for="title" class="activity-label">
                            Activity Title
                            <span class="text-[#B98291]">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            class="activity-input"
                            placeholder="e.g. Website Development, UI Design..."
                            maxlength="255"
                            required
                        >

                        <div class="flex justify-between gap-3">
                            <p class="activity-hint">
                                Give your activity a short and clear title.
                            </p>

                            <span id="titleCounter" class="activity-hint">
                                {{ strlen(old('title', '')) }}/255
                            </span>
                        </div>

                        @error('title')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- DATE --}}
                    <div class="mb-6">
                        <label for="activity_date" class="activity-label">
                            Activity Date
                            <span class="text-[#B98291]">*</span>
                        </label>

                        <input
                            type="date"
                            id="activity_date"
                            name="activity_date"
                            value="{{ old('activity_date', now()->format('Y-m-d')) }}"
                            class="activity-input"
                            required
                        >

                        <p class="activity-hint">
                            Select the date when this activity was performed.
                        </p>

                        @error('activity_date')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- DESCRIPTION --}}
                    <div>
                        <label for="description" class="activity-label">
                            Activity Description
                            <span class="text-[#B98291]">*</span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="7"
                            class="activity-input resize-y"
                            placeholder="Describe what you worked on today, the tasks you completed, what you learned, and any challenges you encountered..."
                            required
                        >{{ old('description') }}</textarea>

                        <p class="activity-hint">
                            Write a detailed description of your internship activities.
                        </p>

                        @error('description')
                            <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                {{-- DOCUMENTATION UPLOAD --}}
                <div class="activity-panel p-5 sm:p-7">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-[#FCEEF1] flex items-center justify-center text-xl">
                            ♧
                        </div>

                        <div>
                            <h2 class="font-bold text-lg">
                                Activity Documentation
                            </h2>

                            <p class="text-xs text-[#927D84] mt-1">
                                Add photos to support your activity report.
                            </p>
                        </div>
                    </div>


                    {{-- UPLOAD ZONE --}}
                    <div id="uploadZone" class="upload-zone p-7 sm:p-10 text-center">

                        <input
                            type="file"
                            id="photos"
                            name="photos[]"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="hidden"
                        >

                        <div class="w-16 h-16 rounded-2xl bg-white shadow-sm mx-auto flex items-center justify-center mb-4">
                            <svg width="34" height="34" viewBox="0 0 24 24"
                                 fill="none" stroke="#B98291" stroke-width="1.6"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 16V4"/>
                                <path d="m7 9 5-5 5 5"/>
                                <path d="M4 16.5v2A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5v-2"/>
                            </svg>
                        </div>

                        <h3 class="font-bold text-[#49383E]">
                            Drop your photos here
                        </h3>

                        <p class="text-sm text-[#927D84] mt-2">
                            or
                            <button type="button"
                                    id="browsePhotos"
                                    class="font-bold text-[#B98291] hover:underline">
                                browse files
                            </button>
                        </p>

                        <p class="text-xs text-[#927D84] mt-4">
                            JPG, JPEG, PNG, WEBP · Maximum 5 photos · 5 MB each
                        </p>

                    </div>


                    {{-- PHOTO PREVIEW --}}
                    <div id="previewSection" class="hidden mt-6">

                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="font-bold text-sm">
                                    Selected Photos
                                </h3>

                                <p id="photoCount" class="text-xs text-[#927D84] mt-1">
                                    0 photos selected
                                </p>
                            </div>

                            <button type="button"
                                    id="clearPhotos"
                                    class="text-xs font-semibold text-[#B98291] hover:underline">
                                Remove all
                            </button>
                        </div>

                        <div id="photoPreview"
                             class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        </div>

                    </div>


                    @error('photos')
                        <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                    @enderror

                    @error('photos.*')
                        <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
                    @enderror

                </div>

            </div>


            {{-- RIGHT: SUMMARY AND ACTION --}}
            <div class="space-y-6">

                {{-- TIPS CARD --}}
                <div class="activity-panel p-5">

                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-xl">♡</span>
                        <h2 class="font-bold">Writing Tips</h2>
                    </div>

                    <div class="space-y-4 text-sm">

                        <div class="flex gap-3">
                            <span class="text-[#B98291] font-bold">01.</span>

                            <div>
                                <p class="font-semibold">Be specific</p>
                                <p class="text-xs text-[#927D84] mt-1">
                                    Explain the tasks you actually completed.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="text-[#B98291] font-bold">02.</span>

                            <div>
                                <p class="font-semibold">Record what you learned</p>
                                <p class="text-xs text-[#927D84] mt-1">
                                    Include new skills and knowledge you gained.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="text-[#B98291] font-bold">03.</span>

                            <div>
                                <p class="font-semibold">Add documentation</p>
                                <p class="text-xs text-[#927D84] mt-1">
                                    Use photos that support your activity report.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- SAVE CARD --}}
                <div class="activity-panel p-5">

                    <h2 class="font-bold mb-2">
                        Ready to save?
                    </h2>

                    <p class="text-xs text-[#927D84] leading-relaxed mb-5">
                        Make sure all information is correct before submitting
                        your activity report.
                    </p>

                    <div class="rounded-xl bg-[#FCEEF1] p-4 mb-5">
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-[#927D84]">Activity title</span>
                            <span id="summaryTitle" class="font-semibold text-[#49383E] text-right ml-2">
                                Not filled
                            </span>
                        </div>

                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-[#927D84]">Activity date</span>
                            <span id="summaryDate" class="font-semibold text-[#49383E]">
                                Not selected
                            </span>
                        </div>

                        <div class="flex justify-between text-xs">
                            <span class="text-[#927D84]">Documentation</span>
                            <span id="summaryPhotos" class="font-semibold text-[#49383E]">
                                0 photos
                            </span>
                        </div>
                    </div>

                    <button type="submit"
                            id="submitButton"
                            class="submit-button w-full flex items-center justify-center gap-2">
                        <span>Save Activity</span>
                        <span>→</span>
                    </button>

                    <a href="{{ route('activities.index') }}"
                       class="cancel-button w-full flex items-center justify-center mt-3">
                        Cancel
                    </a>

                    <p class="text-[11px] text-center text-[#927D84] mt-4">
                        Your report will be saved to your journal.
                    </p>

                </div>


                {{-- PRIVACY NOTE --}}
                <div class="rounded-2xl bg-[#F3E3E7] p-5">
                    <div class="flex gap-3">
                        <span class="text-xl">🔒</span>

                        <div>
                            <h3 class="font-bold text-sm">
                                Your Journal
                            </h3>

                            <p class="text-xs text-[#927D84] mt-1 leading-relaxed">
                                Your activity is associated with your logged-in
                                account.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>


{{-- PHOTO PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const fileInput = document.getElementById('photos');
    const uploadZone = document.getElementById('uploadZone');
    const browseButton = document.getElementById('browsePhotos');
    const previewSection = document.getElementById('previewSection');
    const previewContainer = document.getElementById('photoPreview');
    const photoCount = document.getElementById('photoCount');
    const clearButton = document.getElementById('clearPhotos');

    const titleInput = document.getElementById('title');
    const dateInput = document.getElementById('activity_date');

    const titleCounter = document.getElementById('titleCounter');
    const summaryTitle = document.getElementById('summaryTitle');
    const summaryDate = document.getElementById('summaryDate');
    const summaryPhotos = document.getElementById('summaryPhotos');

    const submitButton = document.getElementById('submitButton');

    let selectedFiles = [];

    const MAX_FILES = 5;
    const MAX_SIZE = 5 * 1024 * 1024;

    browseButton.addEventListener('click', function (event) {
        event.stopPropagation();
        fileInput.click();
    });

    uploadZone.addEventListener('click', function (event) {
        if (event.target.closest('button')) return;
        fileInput.click();
    });

    fileInput.addEventListener('change', function () {
        addFiles(Array.from(fileInput.files));
    });

    function addFiles(files) {

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        files.forEach(function (file) {

            if (!allowedTypes.includes(file.type)) {
                alert(file.name + ' is not a supported image format.');
                return;
            }

            if (file.size > MAX_SIZE) {
                alert(file.name + ' exceeds the 5 MB size limit.');
                return;
            }

            if (selectedFiles.length >= MAX_FILES) {
                alert('You can upload a maximum of 5 photos.');
                return;
            }

            const duplicate = selectedFiles.some(function (existing) {
                return existing.name === file.name &&
                       existing.size === file.size &&
                       existing.lastModified === file.lastModified;
            });

            if (!duplicate) {
                selectedFiles.push(file);
            }

        });

        updateFileInput();
        renderPreviews();
    }

    function updateFileInput() {

        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        fileInput.files = dataTransfer.files;
    }

    function renderPreviews() {

        previewContainer.innerHTML = '';

        if (selectedFiles.length === 0) {
            previewSection.classList.add('hidden');
        } else {
            previewSection.classList.remove('hidden');
        }

        selectedFiles.forEach(function (file, index) {

            const reader = new FileReader();

            reader.onload = function (event) {

                const wrapper = document.createElement('div');
                wrapper.className = 'photo-preview';

                const image = document.createElement('img');
                image.src = event.target.result;
                image.alt = 'Activity documentation';

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'photo-remove';
                removeButton.innerHTML = '&times;';
                removeButton.setAttribute('aria-label', 'Remove photo');

                removeButton.addEventListener('click', function () {
                    selectedFiles.splice(index, 1);
                    updateFileInput();
                    renderPreviews();
                });

                wrapper.appendChild(image);
                wrapper.appendChild(removeButton);

                previewContainer.appendChild(wrapper);
            };

            reader.readAsDataURL(file);

        });

        const count = selectedFiles.length;

        photoCount.textContent = count + ' of ' + MAX_FILES + ' photos selected';
        summaryPhotos.textContent = count + ' photos';
    }

    clearButton.addEventListener('click', function () {
        selectedFiles = [];
        updateFileInput();
        renderPreviews();
    });

    // Drag and drop
    ['dragenter', 'dragover'].forEach(function (eventName) {

        uploadZone.addEventListener(eventName, function (event) {
            event.preventDefault();
            event.stopPropagation();
            uploadZone.classList.add('dragging');
        });

    });

    ['dragleave', 'drop'].forEach(function (eventName) {

        uploadZone.addEventListener(eventName, function (event) {
            event.preventDefault();
            event.stopPropagation();
            uploadZone.classList.remove('dragging');
        });

    });

    uploadZone.addEventListener('drop', function (event) {
        addFiles(Array.from(event.dataTransfer.files));
    });

    // Live title summary
    function updateTitle() {

        const value = titleInput.value.trim();

        summaryTitle.textContent = value || 'Not filled';
        titleCounter.textContent = titleInput.value.length + '/255';
    }

    titleInput.addEventListener('input', updateTitle);
    updateTitle();

    // Live date summary
    function updateDate() {

        if (!dateInput.value) {
            summaryDate.textContent = 'Not selected';
            return;
        }

        const date = new Date(dateInput.value + 'T00:00:00');

        summaryDate.textContent = date.toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    dateInput.addEventListener('change', updateDate);
    updateDate();

    // Prevent double submission
    document.getElementById('activityForm').addEventListener('submit', function () {

        submitButton.disabled = true;
        submitButton.innerHTML = '<span>Saving Activity...</span>';

        submitButton.style.opacity = '0.7';
        submitButton.style.cursor = 'wait';

    });

});
</script>

@endsection
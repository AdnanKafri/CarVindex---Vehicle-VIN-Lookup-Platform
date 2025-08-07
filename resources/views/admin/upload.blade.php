@extends('layouts.app')

@section('title', 'Upload File')

@section('content')
    <div class="upload-container">
        <div class="upload-header">
            <h1>Upload Cars File</h1>
            <p>Upload JSON files to add new cars to the system.</p>
        </div>

        <!-- نموذج تحميل الملفات -->
        <div class="upload-card">
            <form method="POST" action="{{ route('admin.upload.post') }}" enctype="multipart/form-data" id="upload-form">
                @csrf
                <div class="file-upload">
                    <label for="files" class="file-label" id="file-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span id="file-text">Choose JSON Files or Drag & Drop</span>
                        <input type="file" name="files[]" id="files" class="file-input" accept=".json" multiple required>
                    </label>
                    <small class="file-hint">You can select multiple JSON files.</small>
                </div>

                <button type="submit" class="upload-button">
                    <i class="fas fa-upload"></i> Upload Files
                </button>
            </form>
        </div>

        <!-- رسائل الخطأ -->
        @if ($errors->any())
            <div class="alert alert-error">
                <h5>Error!</h5>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- رسائل النجاح -->
        @if (session('success'))
            <div class="alert alert-success">
                <h5>Success!</h5>
                <p>{{ session('success') }}</p>
            </div>
        @endif
    </div>
@endsection

<style>
    /* التصميم العام */
    .upload-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px 20px;
        color: #ffffff;
    }

    .upload-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .upload-header h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: #c9e257; /* لون أخضر */
    }

    .upload-header p {
        font-size: 1.1rem;
        color: #a0a0a0;
    }

    /* بطاقة تحميل الملفات */
    .upload-card {
        background-color: #2a2a40;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    /* تصميم حقل تحميل الملفات */
    .file-upload {
        margin-bottom: 30px;
    }

    .file-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px;
        border: 2px dashed #c9e257;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .file-label.dragover {
        background-color: rgba(76, 175, 80, 0.2);
        border-color: #45a049;
    }

    .file-label i {
        font-size: 3rem;
        color: #c9e257;
        margin-bottom: 15px;
    }

    .file-label span {
        font-size: 1.2rem;
        color: #ffffff;
        text-align: center;
    }

    .file-input {
        display: none;
    }

    .file-hint {
        display: block;
        margin-top: 10px;
        font-size: 0.9rem;
        color: #a0a0a0;
    }

    /* تصميم زر التحميل */
    .upload-button {
        background-color: #c9e257;
        color: #ffffff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-button:hover {
        background-color: #45a049;
        transform: translateY(-2px);
    }

    .upload-button i {
        margin-right: 10px;
    }

    /* رسائل التنبيه */
    .alert {
        padding: 20px;
        border-radius: 10px;
        margin-top: 30px;
    }

    .alert-error {
        background-color: #f44336;
        color: #ffffff;
    }

    .alert-success {
        background-color: #c9e257;
        color: #ffffff;
    }

    .alert h5 {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .alert p {
        margin: 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('files');
        const fileLabel = document.getElementById('file-label');
        const fileText = document.getElementById('file-text');

        // عرض أسماء الملفات المختارة
        fileInput.addEventListener('change', function () {
            if (fileInput.files.length > 0) {
                let fileNames = [];
                for (let i = 0; i < fileInput.files.length; i++) {
                    fileNames.push(fileInput.files[i].name);
                }
                fileText.textContent = fileNames.join(', ');
            } else {
                fileText.textContent = 'Choose JSON Files or Drag & Drop';
            }
        });

        // دعم السحب والإفلات
        fileLabel.addEventListener('dragover', function (e) {
            e.preventDefault();
            fileLabel.classList.add('dragover');
        });

        fileLabel.addEventListener('dragleave', function () {
            fileLabel.classList.remove('dragover');
        });

        fileLabel.addEventListener('drop', function (e) {
            e.preventDefault();
            fileLabel.classList.remove('dragover');

            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                let fileNames = [];
                for (let i = 0; i < fileInput.files.length; i++) {
                    fileNames.push(fileInput.files[i].name);
                }
                fileText.textContent = fileNames.join(', ');
            }
        });
    });
</script>

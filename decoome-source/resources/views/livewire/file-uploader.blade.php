<script
    src="/assets/vendor/filepond/plugins/filepond-plugin-file-validate-type.min.js"></script>
<script src="/assets/vendor/filepond/plugins/filepond-plugin-image-preview.min.js"></script>
<script src="/assets/vendor/filepond/plugins/filepond-plugin-image-resize.min.js"></script>
<script src="/assets/vendor/filepond/plugins/filepond-plugin-image-transform.min.js"></script>
<link href="/assets/vendor/filepond/plugins/filepond-plugin-image-preview.min.css"
      rel="stylesheet"/>

<div wire:ignore x-data x-init="
    FilePond.registerPlugin(
        FilePondPluginFileValidateType,
        FilePondPluginImagePreview,
        FilePondPluginImageResize,
        FilePondPluginImageTransform
    );

    FilePond.setOptions({
        labelIdle: '@lang('ui.drop_file_or_click')',
        labelFileProcessingComplete: '@lang('ui.upload_complete')',
        labelTapToCancel: '@lang('ui.cancel_upload')',
        labelFileProcessingAborted: '@lang('ui.upload_cancelled')',
        labelFileProcessing: '@lang('ui.uploading')',
        imageResizeTargetWidth: 600,
        imageResizeMode: 'cover',
    });

    FilePond.create($refs.input, {
        allowRevert: true,
        allowRemove: true,
        server: {
            process: (fieldName, file, metadata, load, error, progress, abort) => {
                @this.upload('file', file, load, error, progress)
            },
            revert: (filename, load) => {
                @this.call('removeFile')
                load()
            }
        }
    });
">
    <input type="file" x-ref="input">
</div>
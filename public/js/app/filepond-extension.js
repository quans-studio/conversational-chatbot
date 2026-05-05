document.addEventListener('FilePond:init', () => {
    FilePond.setOptions({
        fileValidateTypeLabelExpectedTypesMap: {
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': 'xlsx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'docx',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation': 'pptx',
            'application/rtf': 'rtf',
            'text/rtf': 'rtf',
            'application/pdf': 'pdf',
            'image/jpeg': 'jpeg',
            'image/png': 'png',
            'image/webp': 'webp',
            'image/gif': 'gif',
            'text/csv': 'csv',
            'text/x-csv': 'csv',
            'application/csv': 'csv',
            'application/x-csv': 'csv',
            'text/comma-separated-values': 'csv',
            'text/x-comma-separated-values': 'csv',
            'text/plain': 'csv',
            'application/vnd.ms-excel': 'xls',
        },
    });
});

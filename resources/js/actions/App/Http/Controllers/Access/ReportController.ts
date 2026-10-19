import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:37
 * @route '/admin/laporan'
 */
        showForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
export const pdf = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pdf.url(options),
    method: 'get',
})

pdf.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
pdf.url = (options?: RouteQueryOptions) => {
    return pdf.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
pdf.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pdf.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
pdf.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pdf.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
    const pdfForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pdf.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
        pdfForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pdf.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::pdf
 * @see app/Http/Controllers/Access/ReportController.php:99
 * @route '/admin/laporan/pdf'
 */
        pdfForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pdf.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pdf.form = pdfForm
/**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
export const excel = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: excel.url(options),
    method: 'get',
})

excel.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/excel',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
excel.url = (options?: RouteQueryOptions) => {
    return excel.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
excel.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: excel.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
excel.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: excel.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
    const excelForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: excel.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
        excelForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: excel.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::excel
 * @see app/Http/Controllers/Access/ReportController.php:127
 * @route '/admin/laporan/excel'
 */
        excelForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: excel.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    excel.form = excelForm
/**
* @see \App\Http\Controllers\Access\ReportController::queueFile
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
export const queueFile = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: queueFile.url(options),
    method: 'post',
})

queueFile.definition = {
    methods: ["post"],
    url: '/admin/laporan/berkas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::queueFile
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
queueFile.url = (options?: RouteQueryOptions) => {
    return queueFile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::queueFile
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
queueFile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: queueFile.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::queueFile
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
    const queueFileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: queueFile.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::queueFile
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
        queueFileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: queueFile.url(options),
            method: 'post',
        })
    
    queueFile.form = queueFileForm
/**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
export const fileStatus = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fileStatus.url(args, options),
    method: 'get',
})

fileStatus.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/berkas/{export}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
fileStatus.url = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { export: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { export: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    export: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        export: typeof args.export === 'object'
                ? args.export.id
                : args.export,
                }

    return fileStatus.definition.url
            .replace('{export}', parsedArgs.export.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
fileStatus.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fileStatus.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
fileStatus.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fileStatus.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
    const fileStatusForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: fileStatus.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
        fileStatusForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: fileStatus.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::fileStatus
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
        fileStatusForm.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: fileStatus.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    fileStatus.form = fileStatusForm
/**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
export const fileDownload = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fileDownload.url(args, options),
    method: 'get',
})

fileDownload.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/berkas/{export}/unduh',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
fileDownload.url = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { export: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { export: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    export: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        export: typeof args.export === 'object'
                ? args.export.id
                : args.export,
                }

    return fileDownload.definition.url
            .replace('{export}', parsedArgs.export.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
fileDownload.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fileDownload.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
fileDownload.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fileDownload.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
    const fileDownloadForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: fileDownload.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
        fileDownloadForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: fileDownload.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::fileDownload
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
        fileDownloadForm.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: fileDownload.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    fileDownload.form = fileDownloadForm
/**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
export const choices = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: choices.url(options),
    method: 'get',
})

choices.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/saringan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
choices.url = (options?: RouteQueryOptions) => {
    return choices.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
choices.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: choices.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
choices.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: choices.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
    const choicesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: choices.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
        choicesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: choices.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::choices
 * @see app/Http/Controllers/Access/ReportController.php:242
 * @route '/admin/laporan/saringan'
 */
        choicesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: choices.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    choices.form = choicesForm
/**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
export const section = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: section.url(options),
    method: 'get',
})

section.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/bagian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
section.url = (options?: RouteQueryOptions) => {
    return section.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
section.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: section.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
section.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: section.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
    const sectionForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: section.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
        sectionForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: section.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::section
 * @see app/Http/Controllers/Access/ReportController.php:322
 * @route '/admin/laporan/bagian'
 */
        sectionForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: section.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    section.form = sectionForm
/**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
export const rows = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rows.url(options),
    method: 'get',
})

rows.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/baris',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
rows.url = (options?: RouteQueryOptions) => {
    return rows.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
rows.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rows.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
rows.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rows.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
    const rowsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: rows.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
        rowsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: rows.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::rows
 * @see app/Http/Controllers/Access/ReportController.php:351
 * @route '/admin/laporan/baris'
 */
        rowsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: rows.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    rows.form = rowsForm
/**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
export const row = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: row.url(args, options),
    method: 'get',
})

row.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/baris/{submission}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
row.url = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { submission: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { submission: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    submission: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        submission: typeof args.submission === 'object'
                ? args.submission.id
                : args.submission,
                }

    return row.definition.url
            .replace('{submission}', parsedArgs.submission.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
row.get = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: row.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
row.head = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: row.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
    const rowForm = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: row.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
        rowForm.get = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: row.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::row
 * @see app/Http/Controllers/Access/ReportController.php:401
 * @route '/admin/laporan/baris/{submission}'
 */
        rowForm.head = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: row.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    row.form = rowForm
/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
export const reasons = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})

reasons.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/alasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
reasons.url = (options?: RouteQueryOptions) => {
    return reasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
reasons.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
reasons.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reasons.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
    const reasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reasons.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
        reasonsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:144
 * @route '/admin/laporan/alasan'
 */
        reasonsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    reasons.form = reasonsForm
/**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
export const storeSnapshot = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeSnapshot.url(options),
    method: 'post',
})

storeSnapshot.definition = {
    methods: ["post"],
    url: '/admin/laporan/cuplikan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
storeSnapshot.url = (options?: RouteQueryOptions) => {
    return storeSnapshot.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
storeSnapshot.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeSnapshot.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
    const storeSnapshotForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeSnapshot.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
        storeSnapshotForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeSnapshot.url(options),
            method: 'post',
        })
    
    storeSnapshot.form = storeSnapshotForm
/**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
export const publishSnapshot = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publishSnapshot.url(args, options),
    method: 'post',
})

publishSnapshot.definition = {
    methods: ["post"],
    url: '/admin/laporan/cuplikan/{snapshot}/terbit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
publishSnapshot.url = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { snapshot: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { snapshot: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    snapshot: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        snapshot: typeof args.snapshot === 'object'
                ? args.snapshot.id
                : args.snapshot,
                }

    return publishSnapshot.definition.url
            .replace('{snapshot}', parsedArgs.snapshot.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
publishSnapshot.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publishSnapshot.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
    const publishSnapshotForm = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publishSnapshot.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
        publishSnapshotForm.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publishSnapshot.url(args, options),
            method: 'post',
        })
    
    publishSnapshot.form = publishSnapshotForm
const ReportController = { show, pdf, excel, queueFile, fileStatus, fileDownload, choices, section, rows, row, reasons, storeSnapshot, publishSnapshot }

export default ReportController
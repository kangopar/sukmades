import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import files from './files'
import snapshots from './snapshots'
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
const reports = {
    show: Object.assign(show, show),
pdf: Object.assign(pdf, pdf),
excel: Object.assign(excel, excel),
files: Object.assign(files, files),
choices: Object.assign(choices, choices),
section: Object.assign(section, section),
rows: Object.assign(rows, rows),
row: Object.assign(row, row),
reasons: Object.assign(reasons, reasons),
snapshots: Object.assign(snapshots, snapshots),
}

export default reports
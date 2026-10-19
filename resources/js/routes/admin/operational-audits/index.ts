import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
})

exportMethod.definition = {
    methods: ["post"],
    url: '/admin/audit-operasional/ekspor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
exportMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
    const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: exportMethod.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
        exportMethodForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: exportMethod.url(options),
            method: 'post',
        })
    
    exportMethod.form = exportMethodForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
export const download = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional/berkas/{auditExport}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
download.url = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { auditExport: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { auditExport: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    auditExport: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        auditExport: typeof args.auditExport === 'object'
                ? args.auditExport.id
                : args.auditExport,
                }

    return download.definition.url
            .replace('{auditExport}', parsedArgs.auditExport.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
download.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
download.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
    const downloadForm = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
        downloadForm.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
        downloadForm.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    download.form = downloadForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
export const show = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional/{audit}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
show.url = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { audit: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { audit: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    audit: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        audit: typeof args.audit === 'object'
                ? args.audit.id
                : args.audit,
                }

    return show.definition.url
            .replace('{audit}', parsedArgs.audit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
show.get = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
show.head = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
    const showForm = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
        showForm.get = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
        showForm.head = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const operationalAudits = {
    export: Object.assign(exportMethod, exportMethod),
download: Object.assign(download, download),
show: Object.assign(show, show),
}

export default operationalAudits
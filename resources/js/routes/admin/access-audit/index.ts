import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
})

exportMethod.definition = {
    methods: ["post"],
    url: '/admin/riwayat-akses/ekspor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
exportMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: exportMethod.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
    const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: exportMethod.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::exportMethod
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
        exportMethodForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: exportMethod.url(options),
            method: 'post',
        })
    
    exportMethod.form = exportMethodForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
export const download = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses/berkas/{auditExport}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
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
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
download.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
download.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
    const downloadForm = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
        downloadForm.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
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
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
export const show = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses/{log}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
show.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { log: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: typeof args.log === 'object'
                ? args.log.id
                : args.log,
                }

    return show.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
show.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
show.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
    const showForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
        showForm.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::show
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
        showForm.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const accessAudit = {
    export: Object.assign(exportMethod, exportMethod),
download: Object.assign(download, download),
show: Object.assign(show, show),
}

export default accessAudit
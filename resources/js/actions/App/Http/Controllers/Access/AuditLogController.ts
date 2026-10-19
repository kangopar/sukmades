import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
export const access = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: access.url(options),
    method: 'get',
})

access.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
access.url = (options?: RouteQueryOptions) => {
    return access.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
access.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: access.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
access.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: access.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
    const accessForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: access.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
        accessForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: access.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::access
 * @see app/Http/Controllers/Access/AuditLogController.php:31
 * @route '/admin/riwayat-akses'
 */
        accessForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: access.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    access.form = accessForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::accessExport
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
export const accessExport = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: accessExport.url(options),
    method: 'post',
})

accessExport.definition = {
    methods: ["post"],
    url: '/admin/riwayat-akses/ekspor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessExport
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
accessExport.url = (options?: RouteQueryOptions) => {
    return accessExport.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessExport
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
accessExport.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: accessExport.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::accessExport
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
    const accessExportForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: accessExport.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::accessExport
 * @see app/Http/Controllers/Access/AuditLogController.php:51
 * @route '/admin/riwayat-akses/ekspor'
 */
        accessExportForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: accessExport.url(options),
            method: 'post',
        })
    
    accessExport.form = accessExportForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
const download48cc7f8755e4e3202790bd67a12a61cb = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download48cc7f8755e4e3202790bd67a12a61cb.url(args, options),
    method: 'get',
})

download48cc7f8755e4e3202790bd67a12a61cb.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses/berkas/{auditExport}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
download48cc7f8755e4e3202790bd67a12a61cb.url = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return download48cc7f8755e4e3202790bd67a12a61cb.definition.url
            .replace('{auditExport}', parsedArgs.auditExport.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
download48cc7f8755e4e3202790bd67a12a61cb.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download48cc7f8755e4e3202790bd67a12a61cb.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
download48cc7f8755e4e3202790bd67a12a61cb.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download48cc7f8755e4e3202790bd67a12a61cb.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
    const download48cc7f8755e4e3202790bd67a12a61cbForm = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download48cc7f8755e4e3202790bd67a12a61cb.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
        download48cc7f8755e4e3202790bd67a12a61cbForm.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download48cc7f8755e4e3202790bd67a12a61cb.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/riwayat-akses/berkas/{auditExport}'
 */
        download48cc7f8755e4e3202790bd67a12a61cbForm.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download48cc7f8755e4e3202790bd67a12a61cb.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    download48cc7f8755e4e3202790bd67a12a61cb.form = download48cc7f8755e4e3202790bd67a12a61cbForm
    /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
const downloadbee54c93eb0f71b4d5946b88fb0de059 = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, options),
    method: 'get',
})

downloadbee54c93eb0f71b4d5946b88fb0de059.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional/berkas/{auditExport}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
downloadbee54c93eb0f71b4d5946b88fb0de059.url = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return downloadbee54c93eb0f71b4d5946b88fb0de059.definition.url
            .replace('{auditExport}', parsedArgs.auditExport.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
downloadbee54c93eb0f71b4d5946b88fb0de059.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
downloadbee54c93eb0f71b4d5946b88fb0de059.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
    const downloadbee54c93eb0f71b4d5946b88fb0de059Form = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
        downloadbee54c93eb0f71b4d5946b88fb0de059Form.get = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::download
 * @see app/Http/Controllers/Access/AuditLogController.php:61
 * @route '/admin/audit-operasional/berkas/{auditExport}'
 */
        downloadbee54c93eb0f71b4d5946b88fb0de059Form.head = (args: { auditExport: number | { id: number } } | [auditExport: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: downloadbee54c93eb0f71b4d5946b88fb0de059.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    downloadbee54c93eb0f71b4d5946b88fb0de059.form = downloadbee54c93eb0f71b4d5946b88fb0de059Form

/**
* Multiple routes resolve to \App\Http\Controllers\Access\AuditLogController::download, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `download['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const download = {
    '/admin/riwayat-akses/berkas/{auditExport}': download48cc7f8755e4e3202790bd67a12a61cb,
    '/admin/audit-operasional/berkas/{auditExport}': downloadbee54c93eb0f71b4d5946b88fb0de059,
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
export const accessShow = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: accessShow.url(args, options),
    method: 'get',
})

accessShow.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses/{log}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
accessShow.url = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return accessShow.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
accessShow.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: accessShow.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
accessShow.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: accessShow.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
    const accessShowForm = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: accessShow.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
        accessShowForm.get = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: accessShow.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::accessShow
 * @see app/Http/Controllers/Access/AuditLogController.php:41
 * @route '/admin/riwayat-akses/{log}'
 */
        accessShowForm.head = (args: { log: number | { id: number } } | [log: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: accessShow.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    accessShow.form = accessShowForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
export const operational = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operational.url(options),
    method: 'get',
})

operational.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operational.url = (options?: RouteQueryOptions) => {
    return operational.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operational.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operational.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
operational.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: operational.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
    const operationalForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: operational.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
        operationalForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operational.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::operational
 * @see app/Http/Controllers/Access/AuditLogController.php:36
 * @route '/admin/audit-operasional'
 */
        operationalForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operational.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    operational.form = operationalForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalExport
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
export const operationalExport = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: operationalExport.url(options),
    method: 'post',
})

operationalExport.definition = {
    methods: ["post"],
    url: '/admin/audit-operasional/ekspor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalExport
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
operationalExport.url = (options?: RouteQueryOptions) => {
    return operationalExport.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalExport
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
operationalExport.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: operationalExport.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalExport
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
    const operationalExportForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: operationalExport.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalExport
 * @see app/Http/Controllers/Access/AuditLogController.php:56
 * @route '/admin/audit-operasional/ekspor'
 */
        operationalExportForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: operationalExport.url(options),
            method: 'post',
        })
    
    operationalExport.form = operationalExportForm
/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
export const operationalShow = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operationalShow.url(args, options),
    method: 'get',
})

operationalShow.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional/{audit}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
operationalShow.url = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return operationalShow.definition.url
            .replace('{audit}', parsedArgs.audit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
operationalShow.get = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: operationalShow.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
operationalShow.head = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: operationalShow.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
    const operationalShowForm = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: operationalShow.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
        operationalShowForm.get = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operationalShow.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AuditLogController::operationalShow
 * @see app/Http/Controllers/Access/AuditLogController.php:46
 * @route '/admin/audit-operasional/{audit}'
 */
        operationalShowForm.head = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: operationalShow.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    operationalShow.form = operationalShowForm
const AuditLogController = { access, accessExport, download, accessShow, operational, operationalExport, operationalShow }

export default AuditLogController
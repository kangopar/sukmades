import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/laporan/berkas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:250
 * @route '/admin/laporan/berkas'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
export const status = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: status.url(args, options),
    method: 'get',
})

status.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/berkas/{export}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
status.url = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return status.definition.url
            .replace('{export}', parsedArgs.export.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
status.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: status.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
status.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: status.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
    const statusForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: status.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
        statusForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: status.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::status
 * @see app/Http/Controllers/Access/ReportController.php:292
 * @route '/admin/laporan/berkas/{export}'
 */
        statusForm.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: status.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    status.form = statusForm
/**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
export const download = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/berkas/{export}/unduh',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
download.url = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return download.definition.url
            .replace('{export}', parsedArgs.export.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
download.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
download.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
    const downloadForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
        downloadForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::download
 * @see app/Http/Controllers/Access/ReportController.php:304
 * @route '/admin/laporan/berkas/{export}/unduh'
 */
        downloadForm.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    download.form = downloadForm
const files = {
    store: Object.assign(store, store),
status: Object.assign(status, status),
download: Object.assign(download, download),
}

export default files
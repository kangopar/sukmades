import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ExportController::store
 * @see app/Http/Controllers/Access/ExportController.php:27
 * @route '/admin/ekspor'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/ekspor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ExportController::store
 * @see app/Http/Controllers/Access/ExportController.php:27
 * @route '/admin/ekspor'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ExportController::store
 * @see app/Http/Controllers/Access/ExportController.php:27
 * @route '/admin/ekspor'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ExportController::store
 * @see app/Http/Controllers/Access/ExportController.php:27
 * @route '/admin/ekspor'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ExportController::store
 * @see app/Http/Controllers/Access/ExportController.php:27
 * @route '/admin/ekspor'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
 */
export const status = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: status.url(args, options),
    method: 'get',
})

status.definition = {
    methods: ["get","head"],
    url: '/admin/ekspor/{export}/status',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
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
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
 */
status.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: status.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
 */
status.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: status.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
 */
    const statusForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: status.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
 */
        statusForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: status.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ExportController::status
 * @see app/Http/Controllers/Access/ExportController.php:93
 * @route '/admin/ekspor/{export}/status'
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
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
 */
export const download = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/admin/ekspor/{export}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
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
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
 */
download.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
 */
download.head = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
 */
    const downloadForm = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: download.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
 */
        downloadForm.get = (args: { export: number | { id: number } } | [exportParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: download.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ExportController::download
 * @see app/Http/Controllers/Access/ExportController.php:106
 * @route '/admin/ekspor/{export}'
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
const exports = {
    store: Object.assign(store, store),
status: Object.assign(status, status),
download: Object.assign(download, download),
}

export default exports
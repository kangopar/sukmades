import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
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
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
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
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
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
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.url = (options?: RouteQueryOptions) => {
    return reasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reasons.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
    const reasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reasons.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
        reasonsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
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
 * @see app/Http/Controllers/Access/ReportController.php:86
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
 * @see app/Http/Controllers/Access/ReportController.php:86
 * @route '/admin/laporan/cuplikan'
 */
storeSnapshot.url = (options?: RouteQueryOptions) => {
    return storeSnapshot.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:86
 * @route '/admin/laporan/cuplikan'
 */
storeSnapshot.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeSnapshot.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:86
 * @route '/admin/laporan/cuplikan'
 */
    const storeSnapshotForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeSnapshot.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::storeSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:86
 * @route '/admin/laporan/cuplikan'
 */
        storeSnapshotForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeSnapshot.url(options),
            method: 'post',
        })
    
    storeSnapshot.form = storeSnapshotForm
/**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:112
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
 * @see app/Http/Controllers/Access/ReportController.php:112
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
 * @see app/Http/Controllers/Access/ReportController.php:112
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
publishSnapshot.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publishSnapshot.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:112
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
    const publishSnapshotForm = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publishSnapshot.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::publishSnapshot
 * @see app/Http/Controllers/Access/ReportController.php:112
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
        publishSnapshotForm.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publishSnapshot.url(args, options),
            method: 'post',
        })
    
    publishSnapshot.form = publishSnapshotForm
const ReportController = { show, reasons, storeSnapshot, publishSnapshot }

export default ReportController
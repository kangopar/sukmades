import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/laporan/cuplikan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::store
 * @see app/Http/Controllers/Access/ReportController.php:199
 * @route '/admin/laporan/cuplikan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\ReportController::publish
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
export const publish = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

publish.definition = {
    methods: ["post"],
    url: '/admin/laporan/cuplikan/{snapshot}/terbit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReportController::publish
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
publish.url = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return publish.definition.url
            .replace('{snapshot}', parsedArgs.snapshot.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::publish
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
publish.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::publish
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
    const publishForm = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::publish
 * @see app/Http/Controllers/Access/ReportController.php:232
 * @route '/admin/laporan/cuplikan/{snapshot}/terbit'
 */
        publishForm.post = (args: { snapshot: number | { id: number } } | [snapshot: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publish.url(args, options),
            method: 'post',
        })
    
    publish.form = publishForm
const snapshots = {
    store: Object.assign(store, store),
publish: Object.assign(publish, publish),
}

export default snapshots
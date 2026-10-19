import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Public\VisitController::store
 * @see app/Http/Controllers/Public/VisitController.php:15
 * @route '/kunjungan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/kunjungan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Public\VisitController::store
 * @see app/Http/Controllers/Public/VisitController.php:15
 * @route '/kunjungan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\VisitController::store
 * @see app/Http/Controllers/Public/VisitController.php:15
 * @route '/kunjungan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Public\VisitController::store
 * @see app/Http/Controllers/Public/VisitController.php:15
 * @route '/kunjungan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Public\VisitController::store
 * @see app/Http/Controllers/Public/VisitController.php:15
 * @route '/kunjungan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
const visits = {
    store: Object.assign(store, store),
}

export default visits
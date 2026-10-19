import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/faq/kategori',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FaqController::store
 * @see app/Http/Controllers/Master/FaqController.php:88
 * @route '/admin/faq/kategori'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
const categories = {
    store: Object.assign(store, store),
}

export default categories
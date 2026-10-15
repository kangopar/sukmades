import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/master/pekerjaan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
export const update = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/master/pekerjaan/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
update.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return update.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
update.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
    const updateForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
        updateForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
const occupation = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
}

export default occupation
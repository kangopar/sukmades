import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/master/pendidikan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
export const update = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/master/pendidikan/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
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
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
update.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
    const updateForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
        updateForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
const education = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
}

export default education
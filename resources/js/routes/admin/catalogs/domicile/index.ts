import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::store
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\CatalogController::destroy
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
export const destroy = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: destroy.url(args, options),
    method: 'post',
})

destroy.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi/{code}/hapus',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::destroy
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
destroy.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::destroy
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
destroy.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: destroy.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::destroy
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
    const destroyForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::destroy
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
        destroyForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, options),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
export const update = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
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
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
update.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
    const updateForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::update
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
        updateForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
const domicile = {
    store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
update: Object.assign(update, update),
}

export default domicile
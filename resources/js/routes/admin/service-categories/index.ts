import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/kategori-pelayanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::index
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:20
 * @route '/admin/kategori-pelayanan'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::store
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:41
 * @route '/admin/kategori-pelayanan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/kategori-pelayanan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::store
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:41
 * @route '/admin/kategori-pelayanan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::store
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:41
 * @route '/admin/kategori-pelayanan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::store
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:41
 * @route '/admin/kategori-pelayanan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::store
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:41
 * @route '/admin/kategori-pelayanan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::update
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:64
 * @route '/admin/kategori-pelayanan/{serviceType}'
 */
export const update = (args: { serviceType: number | { id: number } } | [serviceType: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/kategori-pelayanan/{serviceType}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::update
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:64
 * @route '/admin/kategori-pelayanan/{serviceType}'
 */
update.url = (args: { serviceType: number | { id: number } } | [serviceType: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { serviceType: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { serviceType: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    serviceType: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        serviceType: typeof args.serviceType === 'object'
                ? args.serviceType.id
                : args.serviceType,
                }

    return update.definition.url
            .replace('{serviceType}', parsedArgs.serviceType.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\ServiceCategoryController::update
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:64
 * @route '/admin/kategori-pelayanan/{serviceType}'
 */
update.post = (args: { serviceType: number | { id: number } } | [serviceType: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::update
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:64
 * @route '/admin/kategori-pelayanan/{serviceType}'
 */
    const updateForm = (args: { serviceType: number | { id: number } } | [serviceType: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\ServiceCategoryController::update
 * @see app/Http/Controllers/Master/ServiceCategoryController.php:64
 * @route '/admin/kategori-pelayanan/{serviceType}'
 */
        updateForm.post = (args: { serviceType: number | { id: number } } | [serviceType: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
const serviceCategories = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
update: Object.assign(update, update),
}

export default serviceCategories
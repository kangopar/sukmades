import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
export const publicMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: publicMethod.url(options),
    method: 'get',
})

publicMethod.definition = {
    methods: ["get","head"],
    url: '/hasil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
publicMethod.url = (options?: RouteQueryOptions) => {
    return publicMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
publicMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: publicMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
publicMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: publicMethod.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
    const publicMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: publicMethod.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
        publicMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: publicMethod.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::publicMethod
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
        publicMethodForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: publicMethod.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    publicMethod.form = publicMethodForm
const results = {
    public: Object.assign(publicMethod, publicMethod),
}

export default results
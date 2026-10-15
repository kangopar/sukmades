import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
const PublicHomeController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicHomeController.url(options),
    method: 'get',
})

PublicHomeController.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
PublicHomeController.url = (options?: RouteQueryOptions) => {
    return PublicHomeController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
PublicHomeController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicHomeController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
PublicHomeController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PublicHomeController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
    const PublicHomeControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: PublicHomeController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
        PublicHomeControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: PublicHomeController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicHomeController::__invoke
 * @see app/Http/Controllers/Public/PublicHomeController.php:12
 * @route '/'
 */
        PublicHomeControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: PublicHomeController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    PublicHomeController.form = PublicHomeControllerForm
export default PublicHomeController
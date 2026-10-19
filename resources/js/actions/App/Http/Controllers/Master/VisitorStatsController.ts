import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/statistik-pengunjung',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\VisitorStatsController::index
 * @see app/Http/Controllers/Master/VisitorStatsController.php:17
 * @route '/admin/statistik-pengunjung'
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
const VisitorStatsController = { index }

export default VisitorStatsController
import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
const AccessAuditController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AccessAuditController.url(options),
    method: 'get',
})

AccessAuditController.definition = {
    methods: ["get","head"],
    url: '/admin/riwayat-akses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
AccessAuditController.url = (options?: RouteQueryOptions) => {
    return AccessAuditController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
AccessAuditController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AccessAuditController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
AccessAuditController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AccessAuditController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
    const AccessAuditControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: AccessAuditController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
        AccessAuditControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: AccessAuditController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\AccessAuditController::__invoke
 * @see app/Http/Controllers/Access/AccessAuditController.php:15
 * @route '/admin/riwayat-akses'
 */
        AccessAuditControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: AccessAuditController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    AccessAuditController.form = AccessAuditControllerForm
export default AccessAuditController
import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import snapshots from './snapshots'
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::show
 * @see app/Http/Controllers/Access/ReportController.php:20
 * @route '/admin/laporan'
 */
        showForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
export const reasons = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})

reasons.definition = {
    methods: ["get","head"],
    url: '/admin/laporan/alasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.url = (options?: RouteQueryOptions) => {
    return reasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
reasons.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reasons.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
    const reasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reasons.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
        reasonsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\ReportController::reasons
 * @see app/Http/Controllers/Access/ReportController.php:54
 * @route '/admin/laporan/alasan'
 */
        reasonsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    reasons.form = reasonsForm
const reports = {
    show: Object.assign(show, show),
reasons: Object.assign(reasons, reasons),
snapshots: Object.assign(snapshots, snapshots),
}

export default reports
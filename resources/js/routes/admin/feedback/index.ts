import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import comments79bcd4 from './comments'
import reasonsD144dc from './reasons'
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
export const comments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})

comments.definition = {
    methods: ["get","head"],
    url: '/admin/kritik-saran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.url = (options?: RouteQueryOptions) => {
    return comments.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: comments.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
    const commentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: comments.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
        commentsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
        commentsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    comments.form = commentsForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
export const reasons = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})

reasons.definition = {
    methods: ["get","head"],
    url: '/admin/alasan-nilai-rendah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.url = (options?: RouteQueryOptions) => {
    return reasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reasons.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
    const reasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reasons.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
        reasonsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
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
const feedback = {
    comments: Object.assign(comments, comments79bcd4),
reasons: Object.assign(reasons, reasonsD144dc),
}

export default feedback
import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::invalidate
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:14
 * @route '/admin/pengiriman/{submission}/batal'
 */
export const invalidate = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: invalidate.url(args, options),
    method: 'post',
})

invalidate.definition = {
    methods: ["post"],
    url: '/admin/pengiriman/{submission}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::invalidate
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:14
 * @route '/admin/pengiriman/{submission}/batal'
 */
invalidate.url = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { submission: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { submission: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    submission: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        submission: typeof args.submission === 'object'
                ? args.submission.id
                : args.submission,
                }

    return invalidate.definition.url
            .replace('{submission}', parsedArgs.submission.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::invalidate
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:14
 * @route '/admin/pengiriman/{submission}/batal'
 */
invalidate.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: invalidate.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::invalidate
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:14
 * @route '/admin/pengiriman/{submission}/batal'
 */
    const invalidateForm = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: invalidate.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::invalidate
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:14
 * @route '/admin/pengiriman/{submission}/batal'
 */
        invalidateForm.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: invalidate.url(args, options),
            method: 'post',
        })
    
    invalidate.form = invalidateForm
/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::restore
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:24
 * @route '/admin/pengiriman/{submission}/pulihkan'
 */
export const restore = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

restore.definition = {
    methods: ["post"],
    url: '/admin/pengiriman/{submission}/pulihkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::restore
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:24
 * @route '/admin/pengiriman/{submission}/pulihkan'
 */
restore.url = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { submission: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { submission: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    submission: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        submission: typeof args.submission === 'object'
                ? args.submission.id
                : args.submission,
                }

    return restore.definition.url
            .replace('{submission}', parsedArgs.submission.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::restore
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:24
 * @route '/admin/pengiriman/{submission}/pulihkan'
 */
restore.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::restore
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:24
 * @route '/admin/pengiriman/{submission}/pulihkan'
 */
    const restoreForm = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: restore.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Survey\SubmissionContributionController::restore
 * @see app/Http/Controllers/Survey/SubmissionContributionController.php:24
 * @route '/admin/pengiriman/{submission}/pulihkan'
 */
        restoreForm.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: restore.url(args, options),
            method: 'post',
        })
    
    restore.form = restoreForm
const submissions = {
    invalidate: Object.assign(invalidate, invalidate),
restore: Object.assign(restore, restore),
}

export default submissions
import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulk
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
export const bulk = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulk.url(options),
    method: 'post',
})

bulk.definition = {
    methods: ["post"],
    url: '/admin/alasan-nilai-rendah/massal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulk
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
bulk.url = (options?: RouteQueryOptions) => {
    return bulk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulk
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
bulk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulk.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulk
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
    const bulkForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: bulk.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulk
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
        bulkForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: bulk.url(options),
            method: 'post',
        })
    
    bulk.form = bulkForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
export const show = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/alasan-nilai-rendah/{case}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
show.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return show.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
show.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
show.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
    const showForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        showForm.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::show
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        showForm.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::update
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
export const update = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/alasan-nilai-rendah/{case}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::update
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
update.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return update.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::update
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
update.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::update
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
    const updateForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::update
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        updateForm.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
const reasons = {
    bulk: Object.assign(bulk, bulk),
show: Object.assign(show, show),
update: Object.assign(update, update),
}

export default reasons
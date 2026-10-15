import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
export const show = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/identitas/{respondent}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
show.url = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { respondent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { respondent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    respondent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        respondent: typeof args.respondent === 'object'
                ? args.respondent.id
                : args.respondent,
                }

    return show.definition.url
            .replace('{respondent}', parsedArgs.respondent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
show.get = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
show.head = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
    const showForm = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
        showForm.get = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\IdentityController::__invoke
 * @see app/Http/Controllers/Access/IdentityController.php:15
 * @route '/admin/identitas/{respondent}'
 */
        showForm.head = (args: { respondent: number | { id: number } } | [respondent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const identity = {
    show: Object.assign(show, show),
}

export default identity
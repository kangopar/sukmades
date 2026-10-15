import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/peran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\RoleMatrixController::index
 * @see app/Http/Controllers/Access/RoleMatrixController.php:20
 * @route '/admin/peran'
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
* @see \App\Http\Controllers\Access\RoleMatrixController::update
 * @see app/Http/Controllers/Access/RoleMatrixController.php:44
 * @route '/admin/peran/{role}'
 */
export const update = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/admin/peran/{role}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Access\RoleMatrixController::update
 * @see app/Http/Controllers/Access/RoleMatrixController.php:44
 * @route '/admin/peran/{role}'
 */
update.url = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { role: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { role: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    role: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        role: typeof args.role === 'object'
                ? args.role.id
                : args.role,
                }

    return update.definition.url
            .replace('{role}', parsedArgs.role.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\RoleMatrixController::update
 * @see app/Http/Controllers/Access/RoleMatrixController.php:44
 * @route '/admin/peran/{role}'
 */
update.put = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Access\RoleMatrixController::update
 * @see app/Http/Controllers/Access/RoleMatrixController.php:44
 * @route '/admin/peran/{role}'
 */
    const updateForm = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\RoleMatrixController::update
 * @see app/Http/Controllers/Access/RoleMatrixController.php:44
 * @route '/admin/peran/{role}'
 */
        updateForm.put = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const roles = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
}

export default roles
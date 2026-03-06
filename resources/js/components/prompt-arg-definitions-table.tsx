export interface PromptArgDefinition {
    variable: string;
    description: string;
    example: string;
}

interface PromptArgDefinitionsTableProps {
    definitions: PromptArgDefinition[];
}

export function PromptArgDefinitionsTable({ definitions }: PromptArgDefinitionsTableProps) {
    if (!definitions || definitions.length === 0) {
        return null;
    }

    return (
        <div className="rounded-md border p-3">
            <p className="text-xs font-medium text-muted-foreground uppercase tracking-wide mb-2">Available Variables</p>

            <table className="w-full text-xs">
                <thead>
                    <tr className="border-b">
                        <th className="text-left py-1 pr-4 font-medium">Variable</th>
                        <th className="text-left py-1 pr-4 font-medium">Description</th>
                        <th className="text-left py-1 font-medium">Example</th>
                    </tr>
                </thead>

                <tbody>
                    {definitions.map((def) => (
                        <tr key={def.variable} className="border-b last:border-0">
                            <td className="py-1 pr-4 font-mono text-nowrap">{'{{ $' + def.variable + ' }}'}</td>
                            <td className="py-1 pr-4">{def.description}</td>
                            <td className="py-1 text-muted-foreground">{def.example}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

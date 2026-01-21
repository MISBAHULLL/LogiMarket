import * as React from "react"
import { cn } from "@/lib/utils"

export interface SwitchProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, "type"> {
  label?: string
}

const Switch = React.forwardRef<HTMLInputElement, SwitchProps>(
  ({ className, label, ...props }, ref) => {
    return (
      <label className="inline-flex items-center cursor-pointer">
        <input
          type="checkbox"
          ref={ref}
          className="sr-only peer"
          {...props}
        />
        <div
          className={cn(
            "relative w-11 h-6 bg-gray-200 rounded-full peer",
            "peer-checked:bg-blue-600",
            "peer-focus:ring-4 peer-focus:ring-blue-300",
            "peer-disabled:opacity-50 peer-disabled:cursor-not-allowed",
            "after:content-[''] after:absolute after:top-[2px] after:left-[2px]",
            "after:bg-white after:rounded-full after:h-5 after:w-5",
            "after:transition-all peer-checked:after:translate-x-full",
            className
          )}
        />
        {label && <span className="ml-3 text-sm text-gray-700">{label}</span>}
      </label>
    )
  }
)
Switch.displayName = "Switch"

export { Switch }

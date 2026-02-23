import { Component, Input , Output, EventEmitter} from '@angular/core';
import { RealEstate } from 'src/app/enum/real-estate';

@Component({
  selector: 'app-pagination',
  templateUrl: './pagination.component.html',
  styleUrls: ['./pagination.component.scss']
})
export class PaginationComponent {
  
  @Input() pagination!: number
  pages!:number;
  @Output() curentPage: number = 0;
  Math = Math;
  ngOnInit(): void {
 
 
  }
  
  ngOnChanges(): void {
    this.pages = Math.ceil(Number(this.pagination) / 10);
    this.setPagination(0);
   

  }
  @Output() pageEvent = new EventEmitter<any>();
  

  setPagination(number: number) {
    this.curentPage=number;
    this.pageEvent.emit(this.curentPage);
  
    }
    get pageRange(): number[] {
  return Array.from({ length: this.pages }, (_, i) => i + 1);
}
}
